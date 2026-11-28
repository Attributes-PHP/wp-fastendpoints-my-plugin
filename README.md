# Quick Start - WP-FastEndpoints

<p align="center">
    <a href="https://github.com/attributes-php/wp-fastendpoints-my-plugin/actions"><img alt="GitHub Actions Workflow Status (main)" src="https://img.shields.io/github/actions/workflow/status/attributes-php/wp-fastendpoints-my-plugin/tests.yml"></a>
    <img alt="Supported WordPress Versions" src="https://img.shields.io/badge/6.x-versions?logo=wordpress&label=versions">
    <a href="https://opensource.org/licenses/MIT"><img alt="Software License" src="https://img.shields.io/badge/Licence-MIT-brightgreen"></a>
</p>

**MyPlugin** is a WordPress sample plugin that demonstrates how to use FastEndpoints.

- Follow up our guide at **[Quick Start FastEndpoints Wiki »](https://github.com/attributes-php/wp-fastendpoints/wiki/Quick-start)**

## Features

- Sample router to manipulate blog posts (create, update, retrieve and delete)
- Out of the box Unit tests + Integration tests using [pestphp](https://pestphp.com/), with WordPress provided by a [wp-env](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/) Docker environment
- PHP linter and code style fixer using [mago](https://mago.carthage.software/)
- Composer scripts for running tests + linter + setting up WordPress

## Requirements

- PHP 8.1+
- Node.js (LTS) + Docker, for [wp-env](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/)
- WordPress 6.x
- [attributes-php/wp-fastendpoints](https://packagist.org/packages/attributes-php/wp-fastendpoints)

## Installation

Add plugin to WordPress and then install all the dependencies:

```bash
composer install
npm install
```

## Lint

```bash
composer test:lint
```

## Running tests

```bash
composer test             # Runs linter + unit and integration tests
composer test:unit        # Runs unit tests
composer test:integration # Runs integration tests inside the wp-env container
```

### Setup WordPress

The integration tests run inside a [wp-env](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/)
Docker container, which mounts this plugin and ships the WordPress PHPUnit test suite.
Before running the integration tests you have to start the environment with the WordPress
version you want to use, via:

```bash
composer setup:wp:6.0     # Starts wp-env with the latest 6.0.x version
composer setup:wp:6.1     # Starts wp-env with the latest 6.1.x version
composer setup:wp:6.2     # Starts wp-env with the latest 6.2.x version
composer setup:wp:6.3     # Starts wp-env with the latest 6.3.x version
composer setup:wp:6.4     # Starts wp-env with the latest 6.4.x version
composer setup:wp:6.5     # Starts wp-env with the latest 6.5.x version
composer setup:wp:6.6     # Starts wp-env with the latest 6.6.x version
composer setup:wp:6.7     # Starts wp-env with the latest 6.7.x version
composer setup:wp:latest  # Starts wp-env with the latest x.x.x version
```

Once you are done, stop (or completely remove) the environment with:

```bash
composer env:stop     # Stops the wp-env containers
composer env:destroy  # Removes the wp-env containers, volumes and data
```

MyPlugin was created by **[André Gil](https://www.linkedin.com/in/andre-gil/)** and is open-sourced software licensed under the **[MIT license](https://opensource.org/licenses/MIT)**.
