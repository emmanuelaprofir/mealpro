<?php

session_start();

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
        content="width=device-width, initial-scale=1.0"
    >

    <title>MealPro — Ingrédients</title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>

    <div class="scanlines"></div>

    <div class="grid-bg"></div>


    <?php require_once 'sidebar.php'; ?>


    <main class="page-with-sidebar">


        <!-- =====================================================
             HEADER
             ===================================================== -->

        <header>

            <div>

                <p>
                    MEALPRO / DATABASE
                </p>

                <h1>
                    Ingrédients
                </h1>

                <p>
                    Catalogue nutritionnel
                </p>

            </div>


            <div class="page-status">

                <span class="status-dot"></span>

                DATABASE ONLINE

            </div>

        </header>


        <!-- =====================================================
             ACTIONS
             ===================================================== -->

        <div class="page-actions">

            <a
                href="index.php"
                class="secondary-action"
            >
                ← Dashboard
            </a>


            <a
                href="form/addmeal.php"
                class="secondary-action"
            >
                + Ajouter un repas
            </a>


            <a
                href="form/addingredient.php"
                class="primary-action"
            >
                + Ajouter un ingrédient
            </a>

        </div>


        <!-- =====================================================
             ERROR
             ===================================================== -->

        <?php if (isset($error)): ?>

            <div class="dashboard-alert">

                <span>
                    ERROR
                </span>

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>


        <!-- =====================================================
             TITLE
             ===================================================== -->

        <div class="section-title">

            Liste des ingrédients

            <span class="section-count">

                <?= count($ingredients) ?>

                ENREGISTREMENT<?= count($ingredients) > 1 ? 'S' : '' ?>

            </span>

        </div>


        <!-- =====================================================
             INGREDIENTS
             ===================================================== -->

        <section class="ingredients-grid">


            <?php if (empty($ingredients)): ?>


                <div class="ingredients-empty">

                    <div class="empty-code">
                        [ 00 / NULL ]
                    </div>

                    <h2>
                        Aucun ingrédient trouvé
                    </h2>

                    <p>
                        Votre base de données ne contient
                        actuellement aucun ingrédient.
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


                        <!-- =================================================
                             HEADER
                             ================================================= -->

                        <div class="ingredient-card-header">

                            <span class="ingredient-code">

                                ING /

                                <?= str_pad(
                                    (int) $ingredient['id'],
                                    3,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>

                            </span>


                            <span class="ingredient-indicator">

                                <span></span>

                                ACTIVE

                            </span>

                        </div>


                        <!-- =================================================
                             MAIN
                             ================================================= -->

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

                            <?php else: ?>

                                <p class="ingredient-description empty-description">

                                    Aucune description disponible.

                                </p>

                            <?php endif; ?>


                            <div class="ingredient-measure">

                                <span>
                                    UNIT
                                </span>

                                <?= htmlspecialchars(
                                    $ingredient['measure']
                                ) ?>

                            </div>

                        </div>


                        <!-- =================================================
                             NUTRITION / 100G
                             ================================================= -->

                        <div class="ingredient-nutrition-title">

                            VALEURS NUTRITIONNELLES / 100G

                        </div>


                        <div class="nutrition-grid ingredient-nutrition">


                            <?php if ($ingredient['g_protein_for_100m'] != 0): ?>

                                <div class="nutrition-item">

                                    <span>
                                        PROTÉINES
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
                                        CALORIES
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
                                        LIPIDES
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
                                        ACIDES GRAS SATURÉS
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
                                        FIBRES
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
                                        GLUCIDES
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
                                        SUCRES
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
                                        SEL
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


                        <!-- =================================================
                             FOOTER
                             ================================================= -->

                        <div class="ingredient-card-footer">

                            <span class="ingredient-id">

                                ID :
                                <?= (int) $ingredient['id'] ?>

                            </span>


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

                                    SUPPRIMER

                                </button>

                            </form>

                        </div>


                    </article>


                <?php endforeach; ?>


            <?php endif; ?>


        </section>


        <!-- =====================================================
             FOOTER
             ===================================================== -->

        <div class="dashboard-footer">

            <span>
                MEALPRO CORE
            </span>

            <span>
                /
            </span>

            <span>
                <?= count($ingredients) ?> INGREDIENTS LOADED
            </span>

            <span class="footer-dot"></span>

            <span>
                DATABASE CONNECTED
            </span>

        </div>


    </main>


</body>

</html>