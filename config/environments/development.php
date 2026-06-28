<?php

use Roots\WPConfig\Config;

Config::define('WP_DEBUG', true);
Config::define('WP_DEBUG_LOG', true);
Config::define('WP_DEBUG_DISPLAY', false);
Config::define('SCRIPT_DEBUG', true);
Config::define('SAVEQUERIES', true);

// Disable wp cron — use system cron in prod
Config::define('DISABLE_WP_CRON', true);

ini_set('display_errors', '0');
