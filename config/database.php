<?php

require_once __DIR__ . '/connection.php';

try {
    $file = __DIR__ . '/database.local.php';
    if (!is_file($file) || !is_readable($file)) {
        throw new RuntimeException('Configuration MySQL indisponible.');
    }
    $pdo = openMealProDatabase(require $file);
} catch (Throwable $e) {
    $code = $e instanceof PDOException ? ($e->errorInfo[1] ?? $e->getCode()) : get_class($e);
    error_log("MealPro : connexion MySQL impossible ($code). Vérifier config/database.local.php.");
    http_response_code(503);
    exit('MealPro est temporairement indisponible. Réessayez plus tard.');
}
