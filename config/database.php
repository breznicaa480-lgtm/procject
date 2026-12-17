
<?php

$keys = [
    'DB_HOST',
    'DB_PORT',
    'DB_NAME',
    'DB_USERNAME',
    'DB_PASSWORD'
];

foreach ($keys as $key) {
    $value = getenv($key);

    $found = $value !== false
        || isset($_ENV[$key])
        || isset($_SERVER[$key]);

    error_log($key . ': ' . ($found ? 'FOUND' : 'MISSING'));
}
