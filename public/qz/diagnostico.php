<?php
header('Content-Type: text/plain; charset=UTF-8');
echo "=== Diagnostico QZ DTech ===\n";
echo "PHP " . PHP_VERSION . "\n";
echo "OpenSSL: " . (function_exists('openssl_sign') ? 'OK' : 'FALTA') . "\n\n";

$certPublic = __DIR__ . '/digital-certificate.txt';
$certStorage = dirname(__DIR__, 2) . '/storage/app/qz/digital-certificate.txt';
$keyStorage = dirname(__DIR__, 2) . '/storage/app/qz/private-key.pem';

echo "public/qz/digital-certificate.txt: " . (is_file($certPublic) ? 'OK' : 'FALTA') . "\n";
echo "storage/app/qz/digital-certificate.txt: " . (is_file($certStorage) ? 'OK' : 'FALTA') . "\n";
echo "storage/app/qz/private-key.pem: " . (is_file($keyStorage) ? 'OK' : 'FALTA') . "\n\n";

if (!is_file($keyStorage)) {
    echo "ERRO: private-key.pem nao encontrada no storage.\n";
    exit;
}
$keyPem = file_get_contents($keyStorage);
$pk = openssl_pkey_get_private($keyPem);
echo "Load private key: " . ($pk ? 'OK' : 'INVALIDA') . "\n";

$certPath = is_file($certPublic) ? $certPublic : $certStorage;
if (!is_file($certPath)) {
    echo "ERRO: certificado nao encontrado\n";
    exit;
}
$certPem = file_get_contents($certPath);
$pub = openssl_pkey_get_public($certPem);
echo "Load certificate: " . ($pub ? 'OK' : 'INVALIDO') . "\n";

$msg = 'qz-test-' . time();
$sig = '';
$ok = openssl_sign($msg, $sig, $pk, OPENSSL_ALGO_SHA512);
echo "openssl_sign SHA512: " . ($ok ? 'OK' : 'FALHOU') . "\n";
if ($ok && $pub) {
    $v = openssl_verify($msg, $sig, $pub, OPENSSL_ALGO_SHA512);
    echo "Cert x Key MATCH: " . ($v === 1 ? 'OK' : 'NAO COMBINAM — reimporte o certificado do site') . "\n";
}
echo "\nBase64 sig sample: " . substr(base64_encode($sig), 0, 40) . "...\n";
echo "\nTeste no navegador (logado):\n";
echo "  POST /frenteCaixa/qz/sign deve retornar base64 (nao HTML)\n";
echo "  GET  /qz/digital-certificate.txt deve ter BEGIN CERTIFICATE\n";
