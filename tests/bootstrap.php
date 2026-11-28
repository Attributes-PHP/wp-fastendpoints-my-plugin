<?php

$composer = __DIR__.'/../vendor/autoload.php';
if (! file_exists($composer)) {
    echo "Error locating autoloader in plugins/my-plugin. Please run <code>composer install</code>.\r\n";
    exit(1);
}

require_once $composer;
