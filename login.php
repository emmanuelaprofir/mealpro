
<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/functions/user.php';

if (isset($_GET['profile'])) {
    $profile = $_GET['profile'];
    $users = getAllUserInfo($pdo);

    foreach ($users as $user) {
        if (strtolower($user['name']) === strtolower($profile)) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header('Location: index.php');
            exit;
        }
    }

    header('Location: login.php');
    exit;
}

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>MealPro</title>
    <link rel="icon" type="image/svg+xml" href="assets/img/mark.svg">
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body class="access">
    <main class="gate">
        <h1 class="brand"><img src="assets/img/mark.svg" alt="" width="40">MealPro</h1>
        <h2>Choisissez votre profil</h2>
        <div class="profiles">
            <a href="login.php?profile=chatouni"><img src="assets/img/cat.jpeg" alt="">Chatouni</a>
            <a href="login.php?profile=lapinou"><img src="assets/img/rabbit.png" alt="">Lapinou</a>
        </div>
    </main>
</body>
</html>
