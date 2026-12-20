<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$basePath = in_array(basename(dirname($_SERVER['PHP_SELF'])), ['form', 'profile']) ? '..' : '.';
$navigation = [
    'index.php' => ['Accueil', 'M3 10 12 3l9 7v10H15v-7H9v7H3z'],
    'meals.php' => ['Repas', 'M2 12a10 10 0 0 0 20 0zM8 22h8M7 8c2-2-2-3 0-5m5 5c2-2-2-3 0-5m5 5c2-2-2-3 0-5'],
    'ingredients.php' => ['Ingrédients', 'M5 18C0 5 15 7 21 3c0 12-4 19-16 15zm-2 3 12-11'],
    'profile/calendar.php' => ['Calendrier', 'M3 5h18v16H3zM7 3v4m10-4v4M3 10h18M8 15h2m4 0h2'],
    'profile/statistics.php' => ['Suivi', 'M4 20V10m8 10V4m8 16v-7'],
];
$activePage = ['addmeal.php'=>'meals.php', 'addingredient.php'=>'ingredients.php', 'addcunsumption.php'=>'calendar.php'][$currentPage] ?? $currentPage;
?>
<header class="app-bar">
    <div class="bar-inner">
        <a class="brand" href="<?= $basePath ?>/index.php">
            <img src="<?= $basePath ?>/assets/img/mark.svg" alt="" width="34" height="34">MealPro
        </a>
        <nav aria-label="Navigation principale">
            <?php foreach ($navigation as $path => [$label, $icon]): ?>
                <a href="<?= $basePath ?>/<?= $path ?>" <?= $activePage === basename($path) ? 'aria-current="page"' : '' ?>>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="<?= $icon ?>"/></svg>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <a class="account" href="<?= $basePath ?>/profile/settings.php" aria-label="Paramètres du compte">
            <span><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
            <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 7 0 0 1 16 0"/></svg>
        </a>
    </div>
</header>
