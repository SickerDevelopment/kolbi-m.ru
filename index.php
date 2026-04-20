<?php
#
#
#
#
#

if (!file_exists(__DIR__ . "/vendor/autoload.php") or !file_exists(__DIR__ . "/config.php")) {
    http_response_code(503);
    echo "Not installed";
    return;
}
$autoload = include __DIR__ . "/vendor/autoload.php";
$config = require __DIR__ . "/config.php";
$composer = json_decode(file_get_contents(__DIR__ . "/composer.json"), true);
$npm = json_decode(file_get_contents(__DIR__ . "/package.json"), true);

return 0;
