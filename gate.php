<?php

session_start();

if (
    isset($_SESSION['mealpro_access']) &&
    $_SESSION['mealpro_access'] === true
) {
    header('Location: /mealpro/index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';

    $config = __DIR__ . '/config/gate.local.php';
    $hash = is_file($config) && is_readable($config) ? require $config : null;

    if (!is_string($hash) || $hash === '') {
        error_log('MealPro: config/gate.local.php absent ou illisible. Exécuter bash config/setup-gate.sh.');
        $error = 'Accès indisponible. Contactez l’administrateur.';
    } elseif (is_string($password) && $password !== '' && strlen($password) <= 72
        && password_verify($password, $hash)) {

        session_regenerate_id(true);

        $_SESSION['mealpro_access'] = true;

        header('Location: /mealpro/index.php');
        exit;

    } else {
        $error = 'Mot de passe incorrect.';
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, viewport-fit=cover"
    >
    <link rel="icon" type="image/svg+xml" href="assets/img/mark.svg">
    <title>MealPro — Accès</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body class="access">
    <main class="gate">
        <h1 class="brand"><img src="assets/img/mark.svg" alt="" width="40">MealPro</h1>
        <div class="subtitle">
            Accès privé
        </div>
        <?php if ($error): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <label for="password">
                Mot de passe
            </label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••••••"
                autocomplete="current-password"
                required
                autofocus
            >
            <button type="submit">
                Accéder à MealPro
            </button>
        </form>
    </main>
</body>
</html>
