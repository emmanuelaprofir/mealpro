#!/usr/bin/env bash
set -euo pipefail
umask 077
cd "$(dirname "$0")"

read -r -p 'Hôte MySQL ou chemin du socket [127.0.0.1] : ' host
host=${host:-127.0.0.1}
port=3306
if [[ "$host" != /* ]]; then
    read -r -p 'Port MySQL [3306] : ' port
fi
read -r -p 'Nom de la base MealPro existante : ' dbname
read -r -p 'Utilisateur MySQL de MealPro : ' user
IFS= read -r -s -p 'Mot de passe MySQL : ' password
printf '\n'

# Pass credentials via stdin only. Never include them in the command line.
printf '%s\0' "$host" "${port:-3306}" "$dbname" "$user" "$password" | php -r '
require __DIR__ . "/connection.php";
$values = explode("\0", stream_get_contents(STDIN));
$config = array_combine(["host","port","dbname","user","password"], array_slice($values, 0, 5));
try {
    $pdo = openMealProDatabase($config);
    foreach (["user", "meal", "ingredient", "link", "consumed"] as $table) {
        $pdo->query("SELECT 1 FROM `$table` LIMIT 0");
    }
} catch (InvalidArgumentException $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
} catch (PDOException $e) {
    $code = $e->errorInfo[1] ?? $e->getCode();
    $messages = [
        2002 => "Vérifier le service MySQL, le socket ou l’hôte et le port.",
        2003 => "Vérifier le service MySQL, l’hôte et le port.",
        1045 => "Vérifier le compte MySQL et son mot de passe.",
        1049 => "Vérifier le nom de la base existante.",
        1146 => "Une table MealPro manque dans cette base.",
        1142 => "Le compte ne peut pas lire les tables MealPro.",
    ];
    $detail = extension_loaded("pdo_mysql") ? ($messages[$code] ?? "Vérifier la connexion et les droits.") : "Installer pdo_mysql pour PHP CLI.";
    fwrite(STDERR, "Échec MySQL ($code). $detail Configuration inchangée.\n");
    exit(1);
}

$path = __DIR__ . "/database.local.php";
$tmp = __DIR__ . "/.database-" . bin2hex(random_bytes(12)) . ".php";
$group = is_file($path) ? filegroup($path) : filegroup(__DIR__);
if (function_exists("posix_getgrnam") && function_exists("posix_geteuid") && posix_geteuid() === 0) {
    $web = posix_getgrnam("www-data");
    if ($web && !is_file($path)) $group = $web["gid"];
}
$content = "<?php return " . var_export($config, true) . ";\n";
if (file_put_contents($tmp, $content) !== strlen($content) ||
    ($group !== filegroup($tmp) && !chgrp($tmp, $group)) ||
    !chmod($tmp, 0640) || !rename($tmp, $path)) {
    if (is_file($tmp)) unlink($tmp);
    fwrite(STDERR, "Impossible de sauvegarder la configuration. Vérifier les droits du dossier config.\n");
    exit(1);
}
echo "Connexion et tables vérifiées. Configuration enregistrée.\n";
'
