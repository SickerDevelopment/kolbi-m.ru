<?php
$config = new stdClass;
$config->system = new stdClass;
$config->database = new stdClass;
#region System
# ################################################# #
#
#   System Configuration
#
# ################################################# #
$config->system->debug = true;
# ################################################# #
#
#   Database Configuration
#
# ################################################# #
$config->database->host = "127.0.0.1";
$config->database->port = 3306;
$config->database->user = "trinity";
$config->database->pass = "trinity";
$config->database->base = "tc11_auth";
$config->database->char = "utf8mb4";
#endregion Database
return $config;
