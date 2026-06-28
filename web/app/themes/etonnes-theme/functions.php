<?php

// Sage 10 entry point — boot the theme via the service provider
if (! defined('ABSPATH')) {
    exit;
}

// Load Composer autoloader for the theme
if (file_exists($autoloader = __DIR__ . '/vendor/autoload.php')) {
    require_once $autoloader;
}

// Boot Sage
(new \Roots\Acorn\Application(
    getInstance: fn () => \Roots\Acorn\Application::getInstance(),
))->boot();
