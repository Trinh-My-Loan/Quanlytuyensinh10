<?php
function mvc_h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function mvc_url($route) {
    global $config;
    return $config['base_url'].'/index.php?route='.rawurlencode($route);
}
function mvc_input($source, $key, $default = '') {
    return isset($source[$key]) && is_scalar($source[$key]) ? trim((string)$source[$key]) : $default;
}
function mvc_csrf_token() {
    // Reuse the token created by the existing application when present.
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = sha1(uniqid(mt_rand(), true));
    return $_SESSION['csrf'];
}
function mvc_csrf_valid($token) {
    if (!is_string($token) || empty($_SESSION['csrf'])) return false;
    if (function_exists('hash_equals')) return hash_equals($_SESSION['csrf'], $token);
    return $_SESSION['csrf'] === $token;
}
