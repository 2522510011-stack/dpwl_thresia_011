<?php
function base_url($path = '')
{
    $base = 'http://localhost/dpwl_thresiajean_011/';
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function redirect($path)
{
    $url = base_url($path);
    if (!headers_sent()) {
        header('Location: ' . $url);
    } else {
        echo "<script>window.location.href='" . $url . "';</script>";
    }
    exit;
}