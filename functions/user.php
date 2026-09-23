<?php
require_once 'log.php';
function checkIfUserExists(PDO $db, string $user_name): bool
{
    $stmt = $db->prepare("SELECT name FROM user WHERE name = :user_name");
    $stmt->execute(['user_name' => $user_name]);
    return $stmt->fetch() !== false;
}

function getAllUserInfo(PDO $db): array
{
    $stmt = $db->prepare("SELECT * FROM user");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getUserById(PDO $db, int $user_id): ?array
{
    $stmt = $db->prepare("SELECT * FROM user WHERE id = :user_id");
    $stmt->execute(['user_id' => $user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}
function createUser(PDO $db, string $name): bool
{
    $stmt = $db->prepare("INSERT INTO user (name) VALUES (:name)");
    createLog($db, $_SESSION['user_id'], date('Y-m-d H:i:s'), 'create', 'user', $db->lastInsertId());
    return $stmt->execute(['name' => $name]);
}

function deleteUser(PDO $db, int $user_id): bool
{
    $stmt = $db->prepare("DELETE FROM user WHERE id = :user_id");
    createLog($db, $_SESSION['user_id'], date('Y-m-d H:i:s'), 'delete', 'user', $user_id);
    return $stmt->execute(['user_id' => $user_id]);
}
function updateUser(PDO $db, int $user_id, string $name): bool
{
    $stmt = $db->prepare("UPDATE user SET name = :name WHERE id = :user_id");
    createLog($db, $_SESSION['user_id'], date('Y-m-d H:i:s'), 'update', 'user', $user_id,'name');
    return $stmt->execute(['name' => $name, 'user_id' => $user_id]);
}
function updateTargetProtein(PDO $db, int $user_id, int $target): bool
{
    $stmt = $db->prepare("UPDATE user SET g_protein_target_per_day = :target WHERE id = :user_id");
    createLog($db, $_SESSION['user_id'], date('Y-m-d H:i:s'), 'update', 'user', $user_id,'g_protein_target_per_day');
    return $stmt->execute(['target' => $target, 'user_id' => $user_id]);
}
function updateTargetCalorie(PDO $db, int $user_id, int $target): bool
{
    $stmt = $db->prepare("UPDATE user SET k_calories_target_per_day = :target WHERE id = :user_id");
    createLog($db, $_SESSION['user_id'], date('Y-m-d H:i:s'), 'update', 'user', $user_id,'k_calories_target_per_day');
    return $stmt->execute(['target' => $target, 'user_id' => $user_id]);
}
?>