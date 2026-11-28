<?php

use MyPlugin\Tests\Helpers;
use Yoast\WPTestUtils\WPIntegration;

$composer = __DIR__.'/../vendor/autoload.php';
if (! file_exists($composer)) {
    echo "Error locating autoloader in plugins/my-plugin. Please run <code>composer install</code>.\r\n";
    exit(1);
}

require_once $composer;

/**
 * Unit tests don't need WordPress. Integration tests are expected to run
 * inside a wp-env container (see the test:integration composer script),
 * which provides the WordPress test suite through the WP_TESTS_DIR
 * environment variable.
 */
if (! Helpers::isIntegrationTest()) {
    return;
}

$wpTestsDir = getenv('WP_TESTS_DIR');
if (! $wpTestsDir || ! file_exists($wpTestsDir.'/includes/functions.php')) {
    echo
        "WP_TESTS_DIR is not set or invalid. Run the integration tests inside wp-env via <code>composer test:integration</code>.\r\n";
    exit(1);
}

// Give access to tests_add_filter() function.
require_once $wpTestsDir.'/includes/functions.php';

/**
 * Manually load the plugin being tested.
 */
function _manually_load_plugin()
{
    require dirname(__DIR__).'/my-plugin.php';
}

tests_add_filter('muplugins_loaded', '_manually_load_plugin');

require_once dirname(__DIR__).'/vendor/yoast/wp-test-utils/src/WPIntegration/bootstrap-functions.php';

/*
 * Bootstrap WordPress. This will also load the Composer autoload file, the PHPUnit Polyfills
 * and the custom autoloader for the TestCase and the mock object classes.
 */
WPIntegration\bootstrap_it();
