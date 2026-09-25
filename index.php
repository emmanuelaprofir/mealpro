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
        content="width=device-width, initial-scale=1.0"
    >
    <link rel="icon" type="image/png" href="assets/img/favicon.png">

    <title>MealPro</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Matrix background -->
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
                    SYSTEM ONLINE
                </p>

                <h1>
                    Dashboard
                </h1>

                <p>
                    Bienvenue,
                    <?= htmlspecialchars($_SESSION['user_name']) ?>
                </p>

            </div>

            <a href="logout.php">

                <button type="button">
                    Déconnexion
                </button>

            </a>

        </header>


        <!-- =====================================================
             WELCOME
             ===================================================== -->

        <section class="dashboard-welcome">

            <div>

                <span class="dashboard-label">
                    MEALPRO / CORE
                </span>

                <h2>
                    Bonjour <?= htmlspecialchars($_SESSION['user_name']) ?>
                </h2>

                <p>
                    Gérez vos repas, vos ingrédients et votre
                    alimentation depuis votre espace personnel.
                </p>

            </div>

            <div class="system-status">

                <span class="status-dot"></span>

                <span>
                    SYSTEM ACTIVE
                </span>

            </div>

        </section>


        <!-- =====================================================
             STATISTICS
             ===================================================== -->

        <section>

            <div class="section-title">
                Vue générale
            </div>


            <div class="dashboard-stats">


                <!-- REPAS -->

                <div class="stat-card">

                    <div class="stat-card-top">

                        <span class="stat-icon">
                            ◫
                        </span>

                        <span class="stat-code">
                            01
                        </span>

                    </div>

                    <div class="stat-value">

                        <?= count($meals) ?>

                    </div>

                    <div class="stat-name">
                        REPAS
                    </div>

                    <div class="stat-line"></div>

                </div>


                <!-- INGREDIENTS -->

                <div class="stat-card">

                    <div class="stat-card-top">

                        <span class="stat-icon">
                            ◈
                        </span>

                        <span class="stat-code">
                            02
                        </span>

                    </div>

                    <div class="stat-value">

                        <?= count($ingredients) ?>

                    </div>

                    <div class="stat-name">
                        INGRÉDIENTS
                    </div>

                    <div class="stat-line"></div>

                </div>


                <!-- USERS -->

                <div class="stat-card">

                    <div class="stat-card-top">

                        <span class="stat-icon">
                            ◎
                        </span>

                        <span class="stat-code">
                            03
                        </span>

                    </div>

                    <div class="stat-value">

                        <?= count($users_info) ?>

                    </div>

                    <div class="stat-name">
                        UTILISATEURS
                    </div>

                    <div class="stat-line"></div>

                </div>


            </div>

        </section>


        <!-- =====================================================
             ACTIONS
             ===================================================== -->

        <section>

            <div class="section-title">
                Actions rapides
            </div>


            <div class="quick-actions">


                <a
                    href="form/addcunsumption.php"
                    class="quick-action"
                >

                    <span class="quick-action-icon">
                        +
                    </span>

                    <span class="quick-action-content">

                        <strong>
                            Consommer un repas
                        </strong>

                        <small>
                            Enregistrer une consommation
                        </small>

                    </span>

                    <span class="quick-action-arrow">
                        →
                    </span>

                </a>


                <a
                    href="form/addmeal.php"
                    class="quick-action"
                >

                    <span class="quick-action-icon">
                        +
                    </span>

                    <span class="quick-action-content">

                        <strong>
                            Ajouter un repas
                        </strong>

                        <small>
                            Créer un nouveau repas
                        </small>

                    </span>

                    <span class="quick-action-arrow">
                        →
                    </span>

                </a>


                <a
                    href="form/addingredient.php"
                    class="quick-action"
                >

                    <span class="quick-action-icon">
                        +
                    </span>

                    <span class="quick-action-content">

                        <strong>
                            Ajouter un ingrédient
                        </strong>

                        <small>
                            Ajouter à votre catalogue
                        </small>

                    </span>

                    <span class="quick-action-arrow">
                        →
                    </span>

                </a>


            </div>

        </section>


        <!-- =====================================================
             CONTENT GRID
             ===================================================== -->

        <div class="dashboard-grid">


            <!-- =================================================
                 REPAS
                 ================================================= -->

            <section class="dashboard-panel">

                <div class="panel-header">

                    <div>

                        <span class="panel-code">
                            DATA / MEALS
                        </span>

                        <h2>
                            Vos repas
                        </h2>

                    </div>

                    <a
                        href="meals.php"
                        class="panel-link"
                    >
                        Voir tout →
                    </a>

                </div>


                <div class="panel-content">

                    <?php if (empty($meals)): ?>

                        <div class="empty-state">

                            <span>
                                [ 00 ]
                            </span>

                            <p>
                                Aucun repas enregistré.
                            </p>

                            <a href="form/addmeal.php">
                                Créer votre premier repas →
                            </a>

                        </div>

                    <?php else: ?>

                        <div class="data-list">

                            <?php

                            /*
                             * On affiche les premiers repas.
                             * La récupération complète reste gérée
                             * par ton backend.
                             */

                            $displayedMeals = array_slice($meals, 0, 5);

                            ?>

                            <?php foreach ($displayedMeals as $meal): ?>

                                <div class="data-row">

                                    <span class="data-indicator"></span>

                                    <span class="data-name">

                                        <?= htmlspecialchars(
                                            $meal['name'] ?? 'Repas'
                                        ) ?>

                                    </span>

                                    <span class="data-arrow">
                                        →
                                    </span>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </div>

            </section>


            <!-- =================================================
                 UTILISATEURS
                 ================================================= -->

            <section class="dashboard-panel">

                <div class="panel-header">

                    <div>

                        <span class="panel-code">
                            SYSTEM / USERS
                        </span>

                        <h2>
                            Utilisateurs
                        </h2>

                    </div>

                </div>


                <div class="panel-content">

                    <?php if (empty($users_info)): ?>

                        <div class="empty-state">

                            <span>
                                [ 00 ]
                            </span>

                            <p>
                                Aucun utilisateur trouvé.
                            </p>

                        </div>

                    <?php else: ?>

                        <div class="data-list">

                            <?php

                            $displayedUsers =
                                array_slice($users_info, 0, 5);

                            ?>

                            <?php foreach ($displayedUsers as $user): ?>

                                <div class="data-row">

                                    <span class="user-status"></span>

                                    <span class="data-name">

                                        <?= htmlspecialchars(
                                            $user['name']
                                        ) ?>

                                    </span>

                                    <span class="user-online">
                                        ONLINE
                                    </span>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </div>

            </section>


        </div>


        <!-- =====================================================
             FOOTER SYSTEM
             ===================================================== -->

        <div class="dashboard-footer">

            <span>
                MEALPRO CORE
            </span>

            <span>
                /
            </span>

            <span>
                DATABASE CONNECTED
            </span>

            <span class="footer-dot"></span>

            <span>
                <?= date('Y') ?>
            </span>

        </div>


    </main>


</body>



</html>