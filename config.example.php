<?php

$isLocal = ($_SERVER['SERVER_NAME'] ?? '') === 'localhost';

if ($isLocal) {
    $dbConfig = [
        'host' => 'localhost',
        'name' => 'bucket_list',
        'user' => 'root',
        'pass' => '',
    ];
} else {
    $dbConfig = [
        'host' => 'studentmysql.miun.se',
        'name' => 'USERNAME',
        'user' => 'USERNAME',
        'pass' => 'PASSWORD',
    ];
}