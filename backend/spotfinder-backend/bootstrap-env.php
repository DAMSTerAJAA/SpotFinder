<?php
// Satu-kali: konfigurasi .env proyek SpotFinder (tidak menyimpan kredensial nyata).
$path = __DIR__ . '/.env';
$s = file_get_contents($path);

$set = [
    'APP_NAME'       => '"SpotFinder"',
    'APP_URL'        => 'http://localhost:8000',
    'APP_LOCALE'     => 'id',
    'APP_FALLBACK_LOCALE' => 'en',
    'APP_TIMEZONE'   => 'Asia/Jakarta',
    'DB_CONNECTION'  => 'mysql',
    'DB_HOST'        => '127.0.0.1',
    'DB_PORT'        => '3306',
    'DB_DATABASE'    => 'spotfinder',
    'DB_USERNAME'    => 'root',
    'DB_PASSWORD'    => '',
    'SESSION_DRIVER' => 'database',
    'QUEUE_CONNECTION' => 'database',
    'CACHE_STORE'    => 'database',
    'SANCTUM_STATEFUL_DOMAINS' => 'localhost,127.0.0.1,localhost:8000',
];

foreach ($set as $key => $value) {
    $line = $key . '=' . $value;
    if (preg_match('/^' . preg_quote($key, '/') . '=.*$/m', $s)) {
        $s = preg_replace('/^' . preg_quote($key, '/') . '=.*$/m', $line, $s, 1);
    } else {
        $s = rtrim($s) . PHP_EOL . $line . PHP_EOL;
    }
}

file_put_contents($path, $s);
echo "OK: .env updated" . PHP_EOL;
