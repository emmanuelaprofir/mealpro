<?php

session_start();
require_once 'protection.php';
require_once 'config/database.php';

require_once 'functions/meal.php';
require_once 'functions/ingredient.php';
require_once 'functions/user.php';

require_once 'controllers/ingredient.php';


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
   SUPPRESSION D'UN INGREDIENT
   ========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['delete_ingredient_id'])
) {

    $result = hardDeleteIngredientController(
        $pdo,
        (int) $_POST['delete_ingredient_id'],
        (int) $_SESSION['user_id']
    );

    if ($result['success']) {

        header('Location: ingredients.php');
        exit;

    }

    $error = $result['message'];

}


/* =========================================================
   DONNEES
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
    <link rel="icon" type="image/svg+xml" href="assets/img/mark.svg">
    <title>MealPro — Ingrédients</title>
    <link
        rel="stylesheet"
        href="style.css?v=2"
    >
</head>
<body>
    <?php require_once 'sidebar.php'; ?>
    <main class="page-with-sidebar">
        <header>
            <div>
                <h1>
                    Ingrédients
                </h1>
                <p>
                    Catalogue nutritionnel
                </p>
            </div>
        </header>
        <div class="page-actions">
            <input id="filter" type="search" aria-label="Rechercher un ingrédient" placeholder="Rechercher un ingrédient…">
            <a class="primary-action" href="form/addingredient.php">＋ Ajouter un ingrédient</a>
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
            Liste des ingrédients
            <span class="section-count">
                <?= count($ingredients) ?>
            </span>
        </div>
        <section class="ingredients-grid">
            <?php if (empty($ingredients)): ?>
                <div class="ingredients-empty">
                    <h2>
                        Aucun ingrédient trouvé
                    </h2>
                    <p>
                        Commencez par en ajouter un.
                    </p>
                    <a
                        href="form/addingredient.php"
                        class="primary-action"
                    >
                        + Créer un ingrédient
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($ingredients as $ingredient): ?>
                    <article class="ingredient-card">
                        <div class="ingredient-main">
                            <h2>
                                <?= htmlspecialchars(
                                    $ingredient['name']
                                ) ?>
                            </h2>
                            <?php if (!empty($ingredient['description'])): ?>
                                <p class="ingredient-description">
                                    <?= htmlspecialchars(
                                        $ingredient['description']
                                    ) ?>
                                </p>
                            <?php endif; ?>
                            <div class="ingredient-measure">
                                Unité
                                <?= htmlspecialchars(
                                    $ingredient['measure']
                                ) ?>
                            </div>
                        </div>
                        <div class="ingredient-nutrition-title">
                            Valeurs pour 100 <?= htmlspecialchars($ingredient["measure"]) ?>
                        </div>
                        <div class="nutrition-grid ingredient-nutrition">
                            <?php if ($ingredient['g_protein_for_100m'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Protéines
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $ingredient['g_protein_for_100m'],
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
                            <?php if ($ingredient['k_calories_for_100m'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Calories
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $ingredient['k_calories_for_100m'],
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
                            <?php if ($ingredient['g_fat_for_100m'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Lipides
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $ingredient['g_fat_for_100m'],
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
                            <?php if ($ingredient['g_saturated_fat_for_100m'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Acides gras saturés
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $ingredient['g_saturated_fat_for_100m'],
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
                            <?php if ($ingredient['g_fiber_for_100m'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Fibres
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $ingredient['g_fiber_for_100m'],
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
                            <?php if ($ingredient['g_carbohydrate_for_100m'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Glucides
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $ingredient['g_carbohydrate_for_100m'],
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
                            <?php if ($ingredient['g_sugar_for_100m'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Sucres
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $ingredient['g_sugar_for_100m'],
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
                            <?php if ($ingredient['g_salt_for_100m'] != 0): ?>
                                <div class="nutrition-item">
                                    <span>
                                        Sel
                                    </span>
                                    <strong>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    $ingredient['g_salt_for_100m'],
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
                        <div class="ingredient-card-footer">
                            <form
                                method="POST"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer cet ingrédient ?');"
                            >
                                <input
                                    type="hidden"
                                    name="delete_ingredient_id"
                                    value="<?= (int) $ingredient['id'] ?>"
                                >
                                <button
                                    type="submit"
                                    class="delete-ingredient-button"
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
