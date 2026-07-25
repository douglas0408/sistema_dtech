<?php
/**
 * Assinatura QZ Tray — /qz/sign.php
 * POST request=<texto>
 * Resposta: base64 SHA512
 */
header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-Requested-With, X-CSRF-TOKEN');
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$toSign = null;
if (isset($_POST['request'])) {
    $toSign = $_POST['request'];
} else {
    $raw = file_get_contents('php://input');
    if ($raw !== false && $raw !== '') {
        $j = json_decode($raw, true);
        if (is_array($j) && isset($j['request'])) {
            $toSign = $j['request'];
        } else {
            parse_str($raw, $arr);
            if (isset($arr['request'])) {
                $toSign = $arr['request'];
            }
        }
    }
}

if ($toSign === null || $toSign === '') {
    http_response_code(400);
    echo 'Missing request data';
    exit;
}

// Procurar private-key.pem
$candidates = [
    __DIR__ . '/../../storage/app/qz/private-key.pem',  // Laravel padrão: raiz/storage/...
    dirname(__DIR__, 2) . '/storage/app/qz/private-key.pem',
    __DIR__ . '/../storage/app/qz/private-key.pem',
    __DIR__ . '/private-key.pem', // fallback se alguém colocar em public/qz
];

$keyPem = null;
$keyUsed = null;
foreach ($candidates as $p) {
    if (is_file($p) && is_readable($p)) {
        $keyPem = file_get_contents($p);
        $keyUsed = $p;
        break;
    }
}

if (!$keyPem) {
    http_response_code(500);
    echo 'Private key not found. Envie storage/app/qz/private-key.pem ao servidor.';
    exit;
}

$privateKey = openssl_pkey_get_private($keyPem);
if (!$privateKey) {
    http_response_code(500);
    echo 'Invalid private key';
    exit;
}

$signature = '';
$ok = openssl_sign($toSign, $signature, $privateKey, OPENSSL_ALGO_SHA512);
if (!$ok) {
    $ok = openssl_sign($toSign, $signature, $privateKey, 'sha512');
}
if (!$ok || $signature === '') {
    http_response_code(500);
    echo 'openssl_sign failed';
    exit;
}

echo base64_encode($signature);
