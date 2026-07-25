<?php
header('Content-Type: text/plain; charset=UTF-8');
$candidates = [
    __DIR__ . '/../../storage/app/qz/private-key.pem',
    __DIR__ . '/../storage/app/qz/private-key.pem',
    dirname(__DIR__, 2) . '/storage/app/qz/private-key.pem',
];
echo "QZ diagnostic\n";
echo "PHP: " . PHP_VERSION . "\n";
echo "OpenSSL: " . (defined('OPENSSL_VERSION_TEXT') ? OPENSSL_VERSION_TEXT : 'n/a') . "\n";
$cert = __DIR__ . '/digital-certificate.txt';
echo "Cert public: " . (is_file($cert) ? 'OK ('.filesize($cert).' bytes)' : 'MISSING') . "\n";
$keyFound = null;
foreach ($candidates as $p) {
    echo "Key try: $p => " . (is_file($p) ? 'FOUND' : 'no') . "\n";
    if (!$keyFound && is_file($p)) $keyFound = $p;
}
if (!$keyFound) { echo "RESULT: private key MISSING\n"; exit; }
$pem = file_get_contents($keyFound);
$pk = openssl_pkey_get_private($pem);
echo "Key load: " . ($pk ? 'OK' : 'FAIL') . "\n";
$msg = 'qz-test-' . time();
$sig = '';
$ok = openssl_sign($msg, $sig, $pk, OPENSSL_ALGO_SHA512);
echo "Sign test: " . ($ok ? 'OK' : 'FAIL') . "\n";
if ($ok) echo "Sig sample: " . substr(base64_encode($sig), 0, 40) . "...\n";
// match cert modulus?
if (is_file($cert) && $pk) {
    $pub = openssl_pkey_get_public(file_get_contents($cert));
    if ($pub) {
        $okv = openssl_verify($msg, $sig, $pub, OPENSSL_ALGO_SHA512);
        echo "Verify with public cert: " . ($okv === 1 ? 'MATCH OK' : 'MISMATCH') . "\n";
    } else {
        echo "Verify: could not load public from cert\n";
    }
}
echo "RESULT: ready\n";
