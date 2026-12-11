<?php
// nginx auth_request gate for Weathermap output.
// 200 = request carries a valid logged-in LibreNMS web session, 401 = it does not.
//
// It runs a cheap authenticated LibreNMS route through the normal kernel (full session /
// cookie handling). For a logged-in user /plugin/p=Weathermap answers 301 to the plugin page;
// for anyone else the auth middleware answers 302 to /login.
define('LARAVEL_START', microtime(true));
require '/opt/librenms/vendor/autoload.php';
$app = require_once '/opt/librenms/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/plugin/p=Weathermap', 'GET', [], $_COOKIE, [], [
    'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
    'HTTP_USER_AGENT' => $_SERVER['HTTP_USER_AGENT'] ?? '',
]);
$response = $kernel->handle($request);
$location = (string) $response->headers->get('Location');
$ok = $response->getStatusCode() === 301 && stripos($location, 'login') === false;

http_response_code($ok ? 200 : 401);
echo $ok ? 'ok' : 'no';
