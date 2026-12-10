<?php
/**
 * Konfigurasi Aplikasi TopanTAI
 * File: app/config/config.php
 */

define('BASEURL', 'http://localhost/TopanTAI/public');
define('APP_NAME', 'TopanTAI - CMS Plant A PT Gajah Tunggal Tbk');
define('DEFAULT_CONTROLLER', 'Dashboard');
define('DEFAULT_METHOD', 'index');

// Helper function URL
if (!function_exists('url')) {
    function url($path = '') {
        return rtrim(BASEURL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('assets')) {
    function assets($path = '') {
        return rtrim(BASEURL, '/') . '/assets/' . ltrim($path, '/');
    }
}

