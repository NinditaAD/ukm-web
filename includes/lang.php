<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['id', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$current_lang = $_SESSION['lang'] ?? 'id';

$translations = [
    'id' => [
        'nav_home'    => 'Beranda',
        'nav_catalog' => 'Katalog',
        'nav_track'   => 'Lacak Pesanan',
        'nav_contact' => 'Kontak',
        'nav_login'   => 'Masuk',
        'nav_cart'    => 'Keranjang',
        'nav_orders'  => 'Pesanan Saya',
        'nav_logout'  => 'Keluar',
    ],
    'en' => [
        'nav_home'    => 'Home',
        'nav_catalog' => 'Catalog',
        'nav_track'   => 'Track Order',
        'nav_contact' => 'Contact',
        'nav_login'   => 'Login',
        'nav_cart'    => 'Cart',
        'nav_orders'  => 'My Orders',
        'nav_logout'  => 'Logout',
    ]
];

function t(string $key): string {
    global $translations, $current_lang;
    return $translations[$current_lang][$key] ?? $translations['id'][$key] ?? $key;
}
