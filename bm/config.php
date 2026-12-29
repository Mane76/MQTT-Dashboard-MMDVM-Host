<?php
session_start();

define('BM_KEY_FILE', '/etc/bm-manager/api.key');

if (!file_exists(BM_KEY_FILE) && file_exists('/etc/bmapi.key')) {
    define('BM_KEY_FILE_ACTIVE', '/etc/bmapi.key');
} else {
    define('BM_KEY_FILE_ACTIVE', BM_KEY_FILE);
}

function loadCredentials(): array {
    $key = '';
    $dev = '';
    if (file_exists(BM_KEY_FILE_ACTIVE) && is_readable(BM_KEY_FILE_ACTIVE)) {
        foreach (file(BM_KEY_FILE_ACTIVE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if (str_starts_with($line, '#') || !str_contains($line, '=')) continue;
            [$k, $v] = explode('=', $line, 2);
            $k = strtolower(trim($k));
            $v = trim($v);
            if ($k === 'apikey')   $key = $v;
            if ($k === 'deviceid') $dev = $v;
        }
    }
    return ['key' => $key, 'device' => $dev];
}

$creds = loadCredentials();

// Nur POST mit gültigem CSRF-Token akzeptieren
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!empty($csrf) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $csrf)) {
        if (!empty($_POST['save_key']))    $creds['key']    = trim($_POST['save_key']);
        if (!empty($_POST['save_device'])) $creds['device'] = trim($_POST['save_device']);
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

define('BM_API_KEY', $creds['key']);
define('DEVICE_ID',  $creds['device']);
define('BM_API',     'https://api.brandmeister.network/v2/device/' . DEVICE_ID);
?>
