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
$meta = json_decode(file_get_contents(__DIR__ . "/config.json"), true);
if ($config->system->debug) {
    ini_set("display_errors", 1);
    ini_set("display_startup_errors", 1);
    error_reporting(E_ALL);
}

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Nette\Database\Connection;
use Nette\Database\Explorer;
use Nette\Database\Structure;
use Nette\Caching\Storages\FileStorage;
use Nette\Database\Conventions\DiscoveredConventions;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\Routing\Loader\YamlFileLoader;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;

$twig_loader = new FilesystemLoader(
    __DIR__ . DIRECTORY_SEPARATOR . "templates"
);
$twig = new Environment(
    $twig_loader,
    [
        "cache" =>  __DIR__ . DIRECTORY_SEPARATOR . "twig_cache",
        "debug" => true,
        "auto_reload" => true,
    ]
);
$twig->addExtension(new \Twig\Extension\DebugExtension());

$twig->addGlobal("meta", $meta);

$routes_loader = new YamlFileLoader(new FileLocator(__DIR__ . DIRECTORY_SEPARATOR . "routes"));
$routes = $routes_loader->load("routes.yaml");

$context = new RequestContext();
$context->fromRequest(Request::createFromGlobals());

$generator = new UrlGenerator($routes, $context);
$matcher = new UrlMatcher($routes, $context);
$database = new stdClass;
try {
    $database->connection = new Connection("mysql:host={$config->database->host};dbname={$config->database->base}", $config->database->user, $config->database->pass);
    $database->storage = new FileStorage(__DIR__ . DIRECTORY_SEPARATOR . "dbc");
    $database->structure = new Structure($database->connection, $database->storage);
    $database->conventions = new DiscoveredConventions($database->structure);
    $database->explorer = new Explorer($database->connection, $database->structure, $database->conventions, $database->storage);
} catch (Nette\Database\ConnectionException $exception) {
    var_dump($exception);
    return 0;
} catch (Exception $exception) {
    var_dump($exception);
    return 0;
}

try {
    $route = $matcher->matchRequest(Request::createFromGlobals());
    [$class, $method] = explode("::", $route["_controller"]);
    $instance = new $class(
        $config,
        $database,
        $twig
    );
    $instance->{$method}($route);
    $response = new Response(
        $instance->content,
        $instance->status,
        //$instance->headers,
    );
    $response->send();
} catch (ResourceNotFoundException $e) {
    var_dump($e);
    //$response->send();
} catch (MethodNotAllowedException $e) {
    var_dump($e);
    //$response->send();
} catch (Exception $e) {
    echo "<pre>";
    var_dump($e);
    echo "</pre>";
    //$response->send();
}
return 0;
