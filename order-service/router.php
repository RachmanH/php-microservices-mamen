<?php

$path = urldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
$file = __DIR__ . $path;

if ($path !== "/" && php_sapi_name() === "cli-server" && is_file($file)) {
    return false;
}

require __DIR__ . "/index.php";