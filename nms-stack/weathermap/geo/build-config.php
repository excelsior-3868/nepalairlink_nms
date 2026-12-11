<?php
// Builds geo/config.js (nodes + links for the live geo map) from a Weathermap .conf file,
// so editing the map in the Weathermap editor updates the geo map too.
//
// Usage: php build-config.php [/path/to/core.conf]      (CLI only; run by map-poller.php every poll)
//
// Node  : every NODE with a LABEL, except marker nodes named mark_*
// Lat/Lng: optional per-node "SET geo_lat <n>" / "SET geo_lng <n>"; otherwise a placeholder derived
//          from the node's x/y position. positions.js (set by clicking a dot on the geo map) overrides both.
// Link  : every LINK with "NODES a b"; port id is taken from the RRD name (port-idNNN.rrd), BANDWIDTH
//          is converted to bits/s. A link is "down-markable" (far) when node b has an fping TARGET.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$conf = $argv[1] ?? '/data/weathermap/core.conf';
$out  = __DIR__ . '/config.js';
$lines = @file($conf, FILE_IGNORE_NEW_LINES);
if ($lines === false) { fwrite(STDERR, "cannot read $conf\n"); exit(1); }

function bw($s) {
    if (!preg_match('/^([\d.]+)\s*([KMGkmg]?)/', trim($s), $m)) return 0;
    $mult = ['' => 1, 'K' => 1e3, 'M' => 1e6, 'G' => 1e9];
    return (float) $m[1] * $mult[strtoupper($m[2])];
}

$nodes = []; $links = []; $cur = null; $kind = null;
foreach ($lines as $line) {
    $t = trim($line);
    if ($t === '' || $t[0] === '#') continue;
    if (preg_match('/^(NODE|LINK)\s+(\S+)/', $t, $m)) {
        $kind = $m[1]; $cur = $m[2];
        if ($cur === 'DEFAULT') { $cur = null; continue; }
        if ($kind === 'NODE') $nodes[$cur] = ['id' => $cur, 'label' => '', 'target' => '', 'x' => 0, 'y' => 0, 'lat' => null, 'lng' => null];
        else $links[$cur] = ['id' => $cur, 'nodes' => [], 'target' => '', 'bw' => 0, 'bwset' => false];
        continue;
    }
    if ($cur === null) continue;
    if ($kind === 'NODE') {
        $n = &$nodes[$cur];
        if (preg_match('/^LABEL(?:\s+(.*))?$/', $t, $m)) $n['label'] = trim($m[1] ?? '');
        elseif (preg_match('/^TARGET\s+(\S+)/', $t, $m)) $n['target'] = $m[1];
        elseif (preg_match('/^POSITION\s+(-?[\d.]+)\s+(-?[\d.]+)/', $t, $m)) { $n['x'] = (float) $m[1]; $n['y'] = (float) $m[2]; }
        elseif (preg_match('/^SET\s+geo_lat\s+(-?[\d.]+)/', $t, $m)) $n['lat'] = (float) $m[1];
        elseif (preg_match('/^SET\s+geo_lng\s+(-?[\d.]+)/', $t, $m)) $n['lng'] = (float) $m[1];
        unset($n);
    } else {
        $l = &$links[$cur];
        if (preg_match('/^NODES\s+(\S+)\s+(\S+)/', $t, $m)) $l['nodes'] = [$m[1], $m[2]];
        elseif (preg_match('/^TARGET\s+(\S+)/', $t, $m)) $l['target'] = $m[1];
        elseif (preg_match('/^BANDWIDTH\s+(\S+)/', $t, $m)) { $l['bw'] = bw($m[1]); $l['bwset'] = true; }
        unset($l);
    }
}

$cfgNodes = [];
foreach ($nodes as $id => $n) {
    if ($n['label'] === '' || strpos($id, 'mark_') === 0) continue;
    // placeholder from pixel position, same scale as the original hand-made layout
    $lat = $n['lat'] ?? round(27.58742 - ($n['y'] - 60) * 0.0003044, 5);
    $lng = $n['lng'] ?? round(86.46515 + ($n['x'] - 200) * 0.0003433, 5);
    $cfgNodes[] = ['id' => $id, 'label' => $n['label'], 'lat' => $lat, 'lng' => $lng];
}
$known = array_column($cfgNodes, 'id');
$cfgLinks = [];
foreach ($links as $id => $l) {
    if (count($l['nodes']) !== 2 || array_diff($l['nodes'], $known)) continue;
    [$a, $b] = $l['nodes'];
    $e = ['id' => $id];
    if (preg_match('#port-id(\d+)\.rrd#', $l['target'], $m)) $e['port'] = (int) $m[1];
    $e += ['a' => $a, 'b' => $b, 'far' => (strpos($nodes[$b]['target'], 'fping:') === 0 && strpos($nodes[$a]['target'], 'fping:') === 0) ? $b : null, 'bw' => $l['bw'] ?: 100e6];
    $cfgLinks[] = $e;
}
if (!$cfgNodes) { fwrite(STDERR, "no nodes found, not writing\n"); exit(1); }

$cfg = ['center' => [27.51, 86.58], 'zoom' => 12, 'nodes' => $cfgNodes, 'links' => $cfgLinks];
$data = "// GENERATED from core.conf by build-config.php (" . date('c') . ") - do not edit by hand.\n"
      . "// Edit the map in the Weathermap editor; set real positions by clicking a dot on the geo map.\n"
      . 'window.GEO_CONFIG = ' . json_encode($cfg, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . ";\n";
$tmp = $out . '.tmp';
if (file_put_contents($tmp, $data) === false || !rename($tmp, $out)) { fwrite(STDERR, "cannot write $out\n"); exit(1); }
echo "geo config: " . count($cfgNodes) . " nodes, " . count($cfgLinks) . " links\n";
