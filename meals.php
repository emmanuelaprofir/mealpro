<?php

session_start();
require_once 'protection.php';
require_once 'config/database.php';

require_once 'functions/meal.php';
require_once 'functions/ingredient.php';
require_once 'functions/user.php';

require_once 'controllers/meal.php';


/* =========================================================
   SESSION
   ========================================================= */

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {

    session_unset();
    session_destroy();

    header('Location: login.php');
    exit;

}


/* =========================================================
   SUPPRESSION D'UN REPAS
   ========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['delete_meal_id'])
) {

    $result = hardDeleteMealController(
        $pdo,
        (int) $_POST['delete_meal_id'],
        (int) $_SESSION['user_id']
    );

    if ($result['success']) {

        header('Location: meals.php');
        exit;

    }

    $error = $result['message'];

}


/* =========================================================
   DONNÉES
   ========================================================= */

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
    <title>MealPro — Repas</title>
    <link
        rel="stylesheet"
        href="style.css?v=2"
    >
    <link rel="icon" type="image/svg+xml" href="assets/img/mark.svg">
</head>
<body>
    <?php require_once 'sidebar.php'; ?>
    <main class="page-with-sidebar">
        <header>
            <div>
                <h1>
                    Vos repas
                </h1>
                <p>
                    Gestion et informations nutritionnelles
                </p>
            </div>
        </header>
        <div class="page-actions">
            <input id="filter" type="search" aria-label="Rechercher un repas" placeholder="Rechercher un repas…">
            <a class="primary-action" href="form/addmeal.php">＋ Ajouter un repas</a>
        </div>
        <p id="no-match" role="status" hidden>Aucun résultat pour cette recherche.</p>
        <?php if (isset($error)): ?>
            <div class="dashboard-alert">
                <span>
                    Erreur
                </span>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <div class="section-title">
            Liste des repas
            <span class="section-count">
                <?= count($meals) ?>
            </span>
        </div>
        <section class="meals-grid">
            <?php if (empty($meals)): ?>
                <div class="meals-empty">
                    <h2>
                        Aucun repas trouvé
                    </h2>
                    <p>
                        Commencez par en ajouter un.
                    </p>
                    <a
                        href="form/addmeal.php"
                        class="primary-action"
                    >
                        + Créer un repas
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($meals as $meal): ?>
                    <?php
                    $nutriments =
                        getNutrimentForMeal(
                            $pdo,
                            $meal['id']
                        );
                    ?>
                    <article class="meal-card">
                        <div class="meal-main">
                            <h2>
                                <?= htmlspecialchars(
                                    $meal['name']
                                ) ?>
                            </h2>
                            <?php if (!empty($meal['description'])): ?>
                                <p class="meal-description">
                                    <?= htmlspecialchars(
                                        $meal['description']
                                    ) ?>
                                </p>
                            <?php endif; ?>
                            <div class="meal-people">
                                <?= htmlspecialchars(
                                    $meal['nbr_ppl']
                                ) ?>
                                personne<?= $meal['nbr_ppl'] > 1 ? 's' : '' ?>
                            </div>
                        </div>
                        <div class="nutrition-grid">
                            <?php if ($nutriments['g_protein'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Protéines
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $nutriments['g_protein'],
                                                    2,
                                                    '.',
                                                    ''
                                                ),
                                                '0'
                                            ),
                                            '.'
                                        ) ?>
                                        g
                                    </strong>
                                </div>
                            <?php endif; ?>
                            <?php if ($nutriments['k_calories'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Calories
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $nutriments['k_calories'],
                                                    2,
                                                    '.',
                                                    ''
                                                ),
                                                '0'
                                            ),
                                            '.'
                                        ) ?>
                                        kcal
                                    </strong>
                                </div>
                            <?php endif; ?>
                            <?php if ($nutriments['g_fat'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Lipides
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $nutriments['g_fat'],
                                                    2,
                                                    '.',
                                                    ''
                                                ),
                                                '0'
                                            ),
                                            '.'
                                        ) ?>
                                        g
                                    </strong>
                                </div>
                            <?php endif; ?>
                            <?php if ($nutriments['g_saturated_fat'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Acides gras saturés
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $nutriments['g_saturated_fat'],
                                                    2,
                                                    '.',
                                                    ''
                                                ),
                                                '0'
                                            ),
                                            '.'
                                        ) ?>
                                        g
                                    </strong>
                                </div>
                            <?php endif; ?>
                            <?php if ($nutriments['g_fiber'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Fibres
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $nutriments['g_fiber'],
                                                    2,
                                                    '.',
                                                    ''
                                                ),
                                                '0'
                                            ),
                                            '.'
                                        ) ?>
                                        g
                                    </strong>
                                </div>
                            <?php endif; ?>
                            <?php if ($nutriments['g_carbohydrate'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Glucides
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $nutriments['g_carbohydrate'],
                                                    2,
                                                    '.',
                                                    ''
                                                ),
                                                '0'
                                            ),
                                            '.'
                                        ) ?>
                                        g
                                    </strong>
                                </div>
                            <?php endif; ?>
                            <?php if ($nutriments['g_sugar'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Sucres
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $nutriments['g_sugar'],
                                                    2,
                                                    '.',
                                                    ''
                                                ),
                                                '0'
                                            ),
                                            '.'
                                        ) ?>
                                        g
                                    </strong>
                                </div>
                            <?php endif; ?>
                            <?php if ($nutriments['g_salt'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Sel
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $nutriments['g_salt'],
                                                    2,
                                                    '.',
                                                    ''
                                                ),
                                                '0'
                                            ),
                                            '.'
                                        ) ?>
                                        g
                                    </strong>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="meal-card-footer">
                            <a class="secondary-action" href="form/addcunsumption.php?meal_id=<?= (int) $meal['id'] ?>">＋ Consommer</a>
                            <form
                                method="POST"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer ce repas ?');"
                            >
                                <input
                                    type="hidden"
                                    name="delete_meal_id"
                                    value="<?= (int) $meal['id'] ?>"
                                >
                                <button
                                    type="submit"
                                    class="delete-meal-button"
                                >
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
    <script src="main.js?v=2"></script>
</body>
</html>
