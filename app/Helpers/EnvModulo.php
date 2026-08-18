<?php
if (!function_exists('env_modulo')) {
    function env_modulo($key, $default = '0') {
        $v = null;
        try { $v = env($key, null); } catch (\Throwable $e) {}
        if ($v === null || $v === '') { $g = @getenv($key); if ($g !== false && $g !== '') $v = $g; }
        if (($v === null || $v === '') && !empty($_ENV[$key])) $v = $_ENV[$key];
        if ($v === null || $v === '') $v = $default;
        $v = trim((string)$v);
        if (strpos($v, '#') !== false) $v = trim(explode('#', $v, 2)[0]);
        return $v;
    }
}
if (!function_exists('env_modulo_ativo')) {
    function env_modulo_ativo($key, $default = '0') {
        return in_array(strtolower(trim((string)env_modulo($key, $default))), ['1','true','yes','on'], true);
    }
}
