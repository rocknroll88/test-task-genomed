<?php

$driver = getenv('DB_DRIVER') ?: 'pgsql';
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: ($driver === 'mysql' ? '3306' : '5432');
$database = getenv('DB_NAME') ?: 'yii2basic';
$username = getenv('DB_USER') ?: ($driver === 'mysql' ? 'root' : 'yii2');
$password = getenv('DB_PASSWORD') ?: ($driver === 'mysql' ? '' : 'yii2pass');

$dsn = sprintf('%s:host=%s;port=%s;dbname=%s', $driver, $host, $port, $database);
$charset = $driver === 'mysql' ? 'utf8mb4' : 'utf8';

return [
    'class' => 'yii\db\Connection',
    'dsn' => $dsn,
    'username' => $username,
    'password' => $password,
    'charset' => $charset,

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
