<?php
// nginx auth_request gate for Weathermap output.
// 200 = request carries a valid logged-in LibreNMS web session, 401 = it does not.
define('LARAVEL_START', microtime(true));
require '/opt/librenms/vendor/autoload.php';
$app = require_once '/opt/librenms/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$app['router']->middleware(['web'])->get('/_wm_auth', function () {
    $ok = Illuminate\Support\Facades\Auth::guard('web')->check();
    return response($ok ? 'ok' : 'no', $ok ? 200 : 401);
});

$request = Illuminate\Http\Request::create('/_wm_auth', 'GET', [], $_COOKIE, [], [
    'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
    'HTTP_USER_AGENT' => $_SERVER['HTTP_USER_AGENT'] ?? '',
]);
$response = $kernel->handle($request);
$code = $response->getStatusCode() === 200 ? 200 : 401;
http_response_code($code);
echo $code === 200 ? 'ok' : 'no';
