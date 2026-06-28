<?php

// Bedrock wp-config.php — do not edit directly
$root_dir = dirname(__DIR__);

if (file_exists($root_dir . '/vendor/autoload.php')) {
    require_once $root_dir . '/vendor/autoload.php';
}

require_once $root_dir . '/config/application.php';
