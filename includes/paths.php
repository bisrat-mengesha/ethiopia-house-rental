<?php
// Build URLs relative to the project root, even when hosted in a subfolder.
function site_url($path)
{
    $root = str_replace('\\', '/', dirname(__DIR__));
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
    $name = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $relative = str_starts_with($script, $root . '/') ? substr($script, strlen($root) + 1) : '';
    $base = $relative !== '' && str_ends_with($name, '/' . $relative)
        ? substr($name, 0, -strlen($relative))
        : '/';
    $base = implode('/', array_map('rawurlencode', array_map('rawurldecode', explode('/', $base))));
    return htmlspecialchars($base . ltrim($path, '/'), ENT_QUOTES, 'UTF-8');
}
