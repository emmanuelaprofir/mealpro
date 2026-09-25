<?php

session_start();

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
        content="width=device-width, initial-scale=1.0"
    >

    <title>MealPro — Repas</title>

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
                    MEALPRO / DATA
                </p>

                <h1>
                    Vos repas
                </h1>

                <p>
                    Gestion et informations nutritionnelles
                </p>

            </div>


            <div class="page-status">

                <span class="status-dot"></span>

                DATABASE ONLINE

            </div>

        </header>


        <!-- =====================================================
             NAVIGATION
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
                class="primary-action"
            >
                + Ajouter un repas
            </a>


            <a
                href="form/addingredient.php"
                class="secondary-action"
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

            Liste des repas

            <span class="section-count">

                <?= count($meals) ?>

                ENREGISTREMENT<?= count($meals) > 1 ? 'S' : '' ?>

            </span>

        </div>


        <!-- =====================================================
             MEALS
             ===================================================== -->

        <section class="meals-grid">


            <?php if (empty($meals)): ?>


                <div class="meals-empty">

                    <div class="empty-code">
                        [ 00 / NULL ]
                    </div>

                    <h2>
                        Aucun repas trouvé
                    </h2>

                    <p>
                        Votre base de données ne contient
                        actuellement aucun repas.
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


                    <article class="meal-card matrix-meal-card">


                        <!-- =================================================
                             CARD HEADER
                             ================================================= -->

                        <div class="meal-card-header">

                            <span class="meal-code">

                                MEAL /

                                <?= str_pad(
                                    (int) $meal['id'],
                                    3,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>

                            </span>


                            <span class="meal-indicator">

                                <span></span>

                                ACTIVE

                            </span>

                        </div>


                        <!-- =================================================
                             NAME
                             ================================================= -->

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

                            <?php else: ?>

                                <p class="meal-description empty-description">

                                    Aucune description disponible.

                                </p>

                            <?php endif; ?>


                            <div class="meal-people">

                                <span>
                                    ◉
                                </span>

                                <?= htmlspecialchars(
                                    $meal['nbr_ppl']
                                ) ?>

                                personne<?= $meal['nbr_ppl'] > 1 ? 's' : '' ?>

                            </div>

                        </div>


                        <!-- =================================================
                             NUTRIMENTS
                             ================================================= -->

                        <div class="nutrition-grid">


                            <?php if ($nutriments['g_protein'] != 0): ?>

                                <div class="nutrition-item">

                                    <span>
                                        PROTÉINES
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
                                        CALORIES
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
                                        LIPIDES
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
                                        ACIDES GRAS SATURÉS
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
                                        FIBRES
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
                                        GLUCIDES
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
                                        SUCRES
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
                                        SEL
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


                        <!-- =================================================
                             DELETE
                             ================================================= -->

                        <div class="meal-card-footer">


                            <span class="meal-id">

                                ID :

                                <?= (int) $meal['id'] ?>

                            </span>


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
                <?= count($meals) ?> MEALS LOADED
            </span>

            <span class="footer-dot"></span>

            <span>
                DATABASE CONNECTED
            </span>

        </div>


    </main>


</body>

</html>