<?php

/**
 * Holds integration tests for the Posts Router
 *
 * The tests run against the live wp-env site over HTTP, so a wp-env instance
 * must be running first: composer setup:wp:latest && composer test:integration
 *
 * @license MIT
 */

declare(strict_types=1);

namespace MyPlugin\Tests\Integration;

use GuzzleHttp\Client;

function appPassword(string $user): string
{
    return trim((string) file_get_contents(__DIR__."/.app-password-{$user}"));
}

function restClient(?string $user = 'admin'): Client
{
    $port = getenv('WP_ENV_PORT') ?: '8888';
    $options = [
        'base_uri' => "http://localhost:{$port}/wp-json/",
        'http_errors' => false,
    ];
    if ($user !== null) {
        $options['auth'] = [$user, appPassword($user)];
    }

    return new Client($options);
}

function currentUserId(Client $client): int
{
    return json_decode((string) $client->get('wp/v2/users/me')->getBody(), true)['id'];
}

function createPost(Client $client, string $title): int
{
    $response = $client->post('my-plugin/v1/posts', [
        'json' => [
            'post_title' => $title,
            'post_status' => 'publish',
            'post_author' => currentUserId($client),
        ],
    ]);

    return json_decode((string) $response->getBody(), true);
}

test('REST API endpoints registered', function () {
    $response = restClient()->get('');
    $routes = json_decode((string) $response->getBody(), true)['routes'] ?? [];

    expect($response->getStatusCode())
        ->toBe(200)
        ->and($routes)
        ->toBeArray()
        ->toHaveKeys([
            '/my-plugin/v1',
            '/my-plugin/v1/posts',
            '/my-plugin/v1/posts/(?P<ID>[\\d]+)',
        ]);
})->group('api', 'posts');

test('Create a new post', function () {
    $client = restClient();
    $userId = currentUserId($client);

    $response = $client->post('my-plugin/v1/posts', [
        'json' => [
            'post_title' => 'My testing message',
            'post_status' => 'publish',
            'post_author' => $userId,
        ],
    ]);

    expect($response->getStatusCode())->toBe(201);
    $postId = json_decode((string) $response->getBody(), true);
    expect($postId)->toBeInt();

    $post = json_decode((string) $client->get("my-plugin/v1/posts/{$postId}")->getBody(), true);
    expect($post)->toEqual([
        'post_title' => 'My testing message',
        'post_author' => $userId,
        'post_status' => 'publish',
    ]);
})->group('api', 'posts');

test('Retrieves a post', function () {
    $client = restClient();
    $userId = currentUserId($client);
    $postId = createPost($client, 'My testing message');

    $response = $client->get("my-plugin/v1/posts/{$postId}");

    expect($response->getStatusCode())
        ->toBe(200)
        ->and(json_decode((string) $response->getBody(), true))
        ->toEqual([
            'post_title' => 'My testing message',
            'post_author' => $userId,
            'post_status' => 'publish',
        ]);
})->group('api', 'posts');

test('Delete a post', function () {
    $client = restClient();
    $postId = createPost($client, 'Delete me');

    $response = $client->delete("my-plugin/v1/posts/{$postId}");
    expect($response->getStatusCode())->toBe(200);

    $post = json_decode((string) $client->get("my-plugin/v1/posts/{$postId}")->getBody(), true);
    expect($post['post_status'])->toBe('trash');
})->group('api', 'posts');

test('Trying to manipulate a post without permissions', function (string $method, string $route) {
    $response = restClient('subscriber')->request($method, "my-plugin/v1{$route}");

    expect($response->getStatusCode())->toBe(403);
})->with([
    ['POST',   '/posts'],
    ['DELETE', '/posts/1'],
])->group('api', 'posts');

test('Endpoints require authentication', function () {
    $response = restClient(null)->get('my-plugin/v1/posts/1');

    expect($response->getStatusCode())->toBeIn([401, 403]);
})->group('api', 'posts');
