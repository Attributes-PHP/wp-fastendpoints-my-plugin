<?php

/**
 * Creates the users and application passwords used by the HTTP integration
 * tests. Runs inside the wp-env cli container via `composer env:prepare-tests`.
 *
 * The generated application passwords are written next to this file (which
 * is bind-mounted into the container), so the tests running on the host can
 * read them.
 */

declare(strict_types=1);

$ensureUser = function (string $login, string $email, string $role): WP_User {
    $user = get_user_by('login', $login);
    if (! $user) {
        $id = wp_create_user($login, wp_generate_password(32), $email);
        $user = get_user_by('id', $id);
    }
    $user->set_role($role);

    return $user;
};

$ensureAppPassword = function (WP_User $user, string $file): void {
    if (file_exists($file)) {
        return;
    }

    $result = WP_Application_Passwords::create_new_application_password($user->ID, ['name' => 'integration-tests']);
    if (is_wp_error($result)) {
        WP_CLI::error($result->get_error_message());
    }

    file_put_contents($file, $result['password']);
};

$ensureAppPassword($ensureUser('admin', 'admin@example.com', 'administrator'), __DIR__.'/.app-password-admin');
$ensureAppPassword(
    $ensureUser('subscriber', 'subscriber@example.com', 'subscriber'),
    __DIR__.'/.app-password-subscriber',
);

echo "Integration test credentials are ready.\n";
