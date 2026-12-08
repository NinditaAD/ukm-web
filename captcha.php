<?php
session_start();
$type = $_GET['t'] ?? 'cust';
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION[$type . '_cap'] = $code;

header('Content-Type: image/svg+xml');
header('Cache-Control: no-store, no-cache, must-revalidate');

echo '<svg xmlns="http://www.w3.org/2000/svg" width="145" height="44" viewBox="0 0 145 44">';
echo '<rect width="145" height="44" rx="6" fill="#f4f6f3"/>';

for ($i = 0; $i < 5; $i++) {
    $x1 = random_int(0, 145); $y1 = random_int(0, 44);
    $x2 = random_int(0, 145); $y2 = random_int(0, 44);
    echo "<line x1='$x1' y1='$y1' x2='$x2' y2='$y2' stroke='#aab9af' stroke-width='1.2'/>";
}

for ($i = 0; $i < strlen($code); $i++) {
    $x = 18 + ($i * 23);
    $y = random_int(26, 33);
    $rot = random_int(-18, 18);
    echo "<text x='$x' y='$y' font-family='monospace' font-size='21' font-weight='bold' fill='#23412d' transform='rotate($rot $x $y)'>{$code[$i]}</text>";
}
echo '</svg>';