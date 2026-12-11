<?php
// Saves dragged node positions from the geo map editor to positions.js.
// Reached only through nginx (login required via auth_request); this script additionally
// requires a LibreNMS admin and a same-origin JSON POST.
header('Content-Type: application/json');
function out($code, $msg, $extra = []) { http_response_code($code); echo json_encode(array_merge(['ok' => $code === 200, 'message' => $msg], $extra)); exit; }

$isCheck = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && isset($_GET['check']);
if (!$isCheck) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') out(405, 'POST only');
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'geo-editor') out(400, 'bad request');
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) out(400, 'bad content type');
}

// Admin check: run the admin-only plugin settings page through LibreNMS and see if it is allowed.
define('LARAVEL_START', microtime(true));
require '/opt/librenms/vendor/autoload.php';
$app = require_once '/opt/librenms/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$probe = Illuminate\Http\Request::create('/plugin/settings', 'GET', [], $_COOKIE, [], [
    'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
    'HTTP_USER_AGENT' => $_SERVER['HTTP_USER_AGENT'] ?? '',
]);
if ($kernel->handle($probe)->getStatusCode() !== 200) out(403, 'admin login required');
if ($isCheck) out(200, 'admin');

// Known node ids come from config.js
$cfg = file_get_contents(__DIR__ . '/config.js');
$json = substr($cfg, strpos($cfg, '{'), strrpos($cfg, '}') - strpos($cfg, '{') + 1);
$known = [];
foreach ((json_decode($json, true)['nodes'] ?? []) as $n) { $known[$n['id']] = true; }

$body = json_decode(file_get_contents('php://input'), true);
$pos = $body['positions'] ?? null;
if (!is_array($pos) || !$pos) out(400, 'no positions');
$clean = [];
foreach ($pos as $id => $p) {
    if (!isset($known[$id])) out(400, 'unknown node ' . $id);
    if (!isset($p['lat'], $p['lng']) || !is_numeric($p['lat']) || !is_numeric($p['lng'])) out(400, 'bad coordinates for ' . $id);
    $lat = round((float) $p['lat'], 6); $lng = round((float) $p['lng'], 6);
    if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) out(400, 'coordinates out of range for ' . $id);
    $clean[$id] = ['lat' => $lat, 'lng' => $lng];
}

$file = __DIR__ . '/positions.js';
if (is_file($file)) { @copy($file, $file . '.bak'); }
$tmp = $file . '.tmp';
$data = "// Written by the geo map editor (" . date('c') . "). Overrides lat/lng in config.js.\nwindow.GEO_POSITIONS = " . json_encode($clean, JSON_PRETTY_PRINT) . ";\n";
if (file_put_contents($tmp, $data) === false || !rename($tmp, $file)) out(500, 'could not write positions.js');
out(200, 'saved', ['count' => count($clean)]);
