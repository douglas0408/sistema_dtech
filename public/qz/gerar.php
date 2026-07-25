<?php
/**
 * Gera novo par certificado + chave para QZ Tray
 * URL: /qz/gerar.php
 */
session_start();

function qz_paths() {
    $base = dirname(__DIR__, 2); // raiz do projeto (acima de public/)
    // se public estiver na raiz do host, sobe 1
    $candidates = [
        $base . '/storage/app/qz',
        dirname(__DIR__) . '/../storage/app/qz',
        __DIR__ . '/../../storage/app/qz',
    ];
    foreach ($candidates as $dir) {
        $real = realpath(dirname($dir));
        if ($real) {
            $full = rtrim($dir, '/');
            return [
                'dir' => $full,
                'key' => $full . '/private-key.pem',
                'cert_storage' => $full . '/digital-certificate.txt',
                'cert_public' => __DIR__ . '/digital-certificate.txt',
            ];
        }
    }
    // fallback
    $full = __DIR__ . '/../../storage/app/qz';
    return [
        'dir' => $full,
        'key' => $full . '/private-key.pem',
        'cert_storage' => $full . '/digital-certificate.txt',
        'cert_public' => __DIR__ . '/digital-certificate.txt',
    ];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /frenteCaixa/config');
    exit;
}

if (!function_exists('openssl_pkey_new')) {
    header('Location: /frenteCaixa/config?qz_erro=' . urlencode('OpenSSL do PHP nao esta ativo'));
    exit;
}

$paths = qz_paths();
if (!is_dir($paths['dir'])) {
    @mkdir($paths['dir'], 0755, true);
}

$config = [
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
    'digest_alg' => 'sha256',
];
$res = openssl_pkey_new($config);
if (!$res) {
    header('Location: /frenteCaixa/config?qz_erro=' . urlencode('Falha ao gerar chave'));
    exit;
}

$dn = [
    'countryName' => 'BR',
    'organizationName' => 'DTech Informatica',
    'commonName' => 'DTech PDV QZ Tray',
];
$csr = openssl_csr_new($dn, $res, $config);
$cert = openssl_csr_sign($csr, null, $res, 3650, $config);
$keyOut = '';
$certOut = '';
openssl_pkey_export($res, $keyOut);
openssl_x509_export($cert, $certOut);

if (!$keyOut || !$certOut) {
    header('Location: /frenteCaixa/config?qz_erro=' . urlencode('Falha ao exportar certificado'));
    exit;
}

@file_put_contents($paths['key'], $keyOut);
@chmod($paths['key'], 0640);
@file_put_contents($paths['cert_storage'], $certOut);
@file_put_contents($paths['cert_public'], $certOut);

header('Location: /frenteCaixa/config?qz_ok=1');
exit;
