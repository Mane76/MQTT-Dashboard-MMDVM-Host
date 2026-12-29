<?php
require_once 'config.php';
header('Content-Type: application/json');

function bmCall(string $endpoint, string $method = 'GET', ?array $body = null): array {
    if (!BM_API_KEY || !DEVICE_ID) {
        return ['success' => false, 'error' => 'API-Key oder Device-ID nicht gesetzt'];
    }
    $url = 'https://api.brandmeister.network/v2/device/' . DEVICE_ID . $endpoint;
    $ch = curl_init();
    $headers = [
        'Authorization: Bearer ' . BM_API_KEY,
        'Content-Type: application/json',
        'Accept: application/json',
    ];
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    if ($method === 'POST' || $method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($body) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);
    curl_close($ch);
    if ($error) return ['success' => false, 'error' => $error];
    $data = json_decode($response, true);
    return [
        'success' => $httpCode >= 200 && $httpCode < 300,
        'http_code' => $httpCode,
        'data' => $data,
    ];
}

$action = $_GET['a'] ?? $_POST['a'] ?? '';

switch ($action) {
    case 'read':
        $r = bmCall('/talkgroup', 'GET');
        if (!$r['success']) { echo json_encode($r); break; }
        $tgs = is_array($r['data']) ? $r['data'] : [];
        $out = ['slot1' => [], 'slot2' => []];
        foreach ($tgs as $tg) {
            $s = (int)($tg['slot'] ?? 0);
            $g = (int)($tg['talkgroup'] ?? 0);
            if ($s === 1) $out['slot1'][] = $g;
            if ($s === 2) $out['slot2'][] = $g;
        }
        $out['slot1'] = array_values(array_unique($out['slot1']));
        $out['slot2'] = array_values(array_unique($out['slot2']));
        sort($out['slot1']);
        sort($out['slot2']);
        echo json_encode(['success' => true] + $out);
        break;

    case 'add':
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf'] ?? '')) {
            echo json_encode(['success' => false, 'error' => 'CSRF-Fehler – Seite neu laden']);
            break;
        }
        $slot = (int)($_POST['slot'] ?? 1);
        $tg   = (int)($_POST['tg'] ?? 0);
        if ($tg < 1) { echo json_encode(['success' => false, 'error' => 'Ungültige TG']); break; }
        echo json_encode(bmCall('/talkgroup', 'POST', ['slot' => $slot, 'group' => $tg]));
        break;

    case 'del':
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf'] ?? '')) {
            echo json_encode(['success' => false, 'error' => 'CSRF-Fehler – Seite neu laden']);
            break;
        }
        $slot = (int)($_POST['slot'] ?? 1);
        $tg   = (int)($_POST['tg'] ?? 0);
        if ($tg < 1) { echo json_encode(['success' => false, 'error' => 'Ungültige TG']); break; }
        echo json_encode(bmCall('/talkgroup/' . $slot . '/' . $tg, 'DELETE'));
        break;

    case 'dropdyn':
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf'] ?? '')) {
            echo json_encode(['success' => false, 'error' => 'CSRF-Fehler – Seite neu laden']);
            break;
        }
        $slot = (int)($_POST['slot'] ?? 1);
        echo json_encode(bmCall('/action/dropDynamicGroups/' . $slot, 'GET'));
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Unbekannte Aktion']);
}
?>
