<?php

if (!headers_sent()) {
    header("Content-Type: application/json; charset=utf-8");
    header("Access-Control-Allow-Origin: *");
}

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Smart Home API');
}

if (!defined('APP_VERSION')) {
    define('APP_VERSION', '1.0');
}
?>
