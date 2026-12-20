<?php

session_start();
require_once 'protection.php';

require_once 'config/database.php';

require_once 'functions/meal.php';
require_once 'functions/ingredient.php';
require_once 'functions/user.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {

    session_unset();
    session_destroy();

    header('Location: login.php');
    exit;
}

$meals = getAllMeals($pdo);
$ingredients = getAllIngredients($pdo);
$users_info = getAllUserInfo($pdo);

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
    <title>MealPro</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
<?php require_once 'sidebar.php'; ?>
<main class="page-with-sidebar">
    <section class="welcome">
        <div>
            <time id="today"></time>
            <h1>Bonjour <?= htmlspecialchars($_SESSION['user_name']) ?></h1>
            <a class="primary-action" href="form/addcunsumption.php">＋ Enregistrer un repas</a>
        </div>
        <img src="assets/img/bowl.svg" alt="">
    </section>
    <script>
        document.getElementById('today').textContent = new Date().toLocaleDateString('fr-FR', {
            weekday: 'long', day: 'numeric', month: 'long'
        });
    </script>
    <div class="shortcuts">
        <a href="profile/calendar.php">Mon calendrier <span>→</span></a>
        <a href="profile/statistics.php">Mon suivi <span>→</span></a>
    </div>
    <div class="library">
        <?php foreach ([
            ['Repas', 'meals.php', 'form/addmeal.php', 'Créer un repas', $meals],
            ['Ingrédients', 'ingredients.php', 'form/addingredient.php', 'Ajouter un ingrédient', $ingredients]
        ] as [$title, $url, $create, $action, $items]): ?>
            <section class="panel">
                <div class="panel-heading">
                    <h2><?= $title ?> <small><?= count($items) ?></small></h2>
                    <a href="<?= $url ?>">Tout voir →</a>
                </div>
                <?php foreach (array_slice($items, 0, 3) as $item): ?>
                    <div class="library-row">
                        <strong><?= htmlspecialchars($item['name']) ?></strong>
                        <span><?= isset($item['nbr_ppl']) ? (int)$item['nbr_ppl'].' pers.' : htmlspecialchars($item['measure'] ?? '') ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (!$items): ?><p>Votre liste est vide.</p><?php endif; ?>
                <a class="secondary-action" href="<?= $create ?>">＋ <?= $action ?></a>
            </section>
        <?php endforeach; ?>
    </div>
    <section class="profiles-list">
        <h2>Profils (<?= count($users_info) ?>)</h2>
        <?php foreach (array_slice($users_info, 0, 5) as $user): ?>
            <span><?= htmlspecialchars($user['name']) ?></span>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
