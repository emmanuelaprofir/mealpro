<?php

function openMealProDatabase(array $config): PDO
{
    foreach (['host', 'dbname', 'user', 'password'] as $key) {
        if (!isset($config[$key]) || !is_string($config[$key]) || $config[$key] === '') {
            throw new InvalidArgumentException("Paramètre MySQL manquant : $key.");
        }
    }

    $host = $config['host'];
    $dbname = $config['dbname'];
    $port = filter_var($config['port'] ?? 3306, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 65535],
    ]);
    if (!$port || preg_match('/[;\x00-\x1f]/', $host . $dbname)) {
        throw new InvalidArgumentException('Hôte, port ou nom de base incorrect.');
    }

    // An absolute path selects a Unix socket. Use 127.0.0.1 for local TCP.
    $endpoint = $host[0] === '/' ? "unix_socket=$host" : "host=$host;port=$port";
    return new PDO(
        "mysql:$endpoint;dbname=$dbname;charset=utf8mb4",
        $config['user'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 5,
        ]
    );
}
