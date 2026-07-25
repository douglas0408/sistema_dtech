<?php
header('Content-Type: text/plain; charset=UTF-8');
echo "=== Diagnostico QZ ===\n";
echo "PHP " . PHP_VERSION . "\n";
$cert = __DIR__ . '/digital-certificate.txt';
echo "Cert public: " . (is_file($cert) ? 'OK' : 'FALTA') . "\n";
$keys = [
    __DIR__ . '/../../storage/app/qz/private-key.pem',
    dirname(__DIR__, 2) . '/storage/app/qz/private-key.pem',
    __DIR__ . '/private-key.pem',
];
$key = null;
foreach ($keys as $p) {
    echo "Key $p : " . (is_file($p) ? 'OK' : 'nao') . "\n";
    if (!$key && is_file($p)) $key = $p;
}
if (!$key) { echo "FALHA: sem private-key\n"; exit; }
$pk = openssl_pkey_get_private(file_get_contents($key));
echo "Load key: " . ($pk ? 'OK' : 'INVALIDA') . "\n";
$msg = 'test-' . time();
$sig = '';
openssl_sign($msg, $sig, $pk, OPENSSL_ALGO_SHA512);
$pub = is_file($cert) ? openssl_pkey_get_public(file_get_contents($cert)) : false;
if ($pub) {
    $v = openssl_verify($msg, $sig, $pub, OPENSSL_ALGO_SHA512);
    echo "Cert x Key: " . ($v === 1 ? 'MATCH OK' : 'NAO COMBINAM') . "\n";
} else {
    echo "Cert x Key: nao testou\n";
}
echo "sign.php existe: " . (is_file(__DIR__.'/sign.php') ? 'OK' : 'FALTA') . "\n";
echo "\nAbra o QZ Tray, importe ESTE certificado de /qz/digital-certificate.txt\n";
