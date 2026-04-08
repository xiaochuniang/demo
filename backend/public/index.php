<?php
/**
 * Application entry point.
 *
 * Requirements:
 *   - PHP >= 7.4
 *   - Yaf extension (https://pecl.php.net/package/yaf)
 *
 * Start a dev server (PHP built-in):
 *   php -S localhost:8080 -t public public/index.php
 */

define('APP_PATH', realpath(dirname(__FILE__) . '/../'));

$app = new Yaf\Application(APP_PATH . '/conf/application.ini');
$app->bootstrap()->run();
