<?php

session_start();
require_once '../protection.php';
require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/ingredient.php';


/* =========================================================
   SESSION
   ========================================================= */

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {

    header('Location: ../login.php');
    exit;

}


$userId = (int) $_SESSION['user_id'];
$profileName = $_SESSION['user_name'];

$profile = $_GET['profile'] ?? $_POST['profile'] ?? '';


/* =========================================================
   FORMULAIRE
   ========================================================= */

$error = null;
$success = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    $description = trim($_POST['description'] ?? '');

    $measure = trim($_POST['measure'] ?? '');

    $g_protein_for_100m = (int) ($_POST['g_protein_for_100m'] ?? 0);

    $k_calories_for_100m = (int) ($_POST['k_calories_for_100m'] ?? 0);

    $g_fat_for_100m = (int) ($_POST['g_fat_for_100m'] ?? 0);

    $g_saturated_fat_for_100m = (int) ($_POST['g_saturated_fat_for_100m'] ?? 0);

    $g_fiber_for_100m = (int) ($_POST['g_fiber_for_100m'] ?? 0);

    $g_carbohydrate_for_100m = (int) ($_POST['g_carbohydrate_for_100m'] ?? 0);

    $g_sugar_for_100m = (int) ($_POST['g_sugar_for_100m'] ?? 0);

    $g_salt_for_100m = (int) ($_POST['g_salt_for_100m'] ?? 0);


    if ($name === '') {

        $error = 'Le nom de l\'ingrédient est obligatoire.';

    } else {

        $result = createIngredientController(
            $pdo,
            $userId,
            $name,
            $description,
            $measure,
            $g_protein_for_100m,
            $k_calories_for_100m,
            $g_fat_for_100m,
            $g_saturated_fat_for_100m,
            $g_fiber_for_100m,
            $g_carbohydrate_for_100m,
            $g_sugar_for_100m,
            $g_salt_for_100m
        );


        if ($result['success']) {

            $success = true;

        } else {

            $error = $result['message'];

        }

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
    <title>MealPro — Nouvel ingrédient</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/mark.svg">
    <link
        rel="stylesheet"
        href="../style.css?v=2"
    >
</head>
<body>
    <?php require_once '../sidebar.php'; ?>
    <main class="page-with-sidebar ingredient-form-page">
        <header>
            <a class="back" href="../ingredients.php">← Ingrédients</a>
            <h1>Nouvel ingrédient</h1>
        </header>
        <?php if ($success): ?>
            <section class="form-result success-result">
                <div class="result-icon">
                    ✓
                </div>
                <div>
                    <h2>
                        Ingrédient créé avec succès
                    </h2>
                    <p>
                        L'ingrédient a été ajouté à votre liste.
                    </p>
                </div>
                <div class="result-actions">
                    <a
                        href="../ingredients.php"
                        class="primary-action"
                    >
                        Voir les ingrédients
                    </a>
                    <a
                        href="addingredient.php"
                        class="secondary-action"
                    >
                        Ajouter un autre
                    </a>
                </div>
            </section>
        <?php else: ?>
            <?php if ($error): ?>
                <div class="dashboard-alert">
                    <span>
                        Erreur
                    </span>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <form
                method="POST"
                class="ingredient-form"
            >
                <section class="form-panel">
                    <div class="form-panel-header">
                        <div>
                            <h2>
                                Informations générales
                            </h2>
                        </div>
                    </div>
                    <div class="form-grid form-grid-main">
                        <div class="form-field">
                            <label for="name">
                                Nom de l'ingrédient
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                maxlength="255"
                                required
                                placeholder="Ex : Poulet"
                                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                            >
                        </div>
                        <div class="form-field">
                            <label for="measure">
                                Unité de mesure
                            </label>
                            <input
                                type="text"
                                id="measure"
                                name="measure"
                                maxlength="50"
                                required
                                placeholder="Ex : g, ml, pièce"
                                value="<?= htmlspecialchars($_POST['measure'] ?? '') ?>"
                            >
                        </div>
                        <div class="form-field form-field-full">
                            <label for="description">
                                Description
                            </label>
                            <textarea
                                id="description"
                                name="description"
                                maxlength="255"
                                placeholder="Description optionnelle..."
                            ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </section>
                <section class="form-panel nutrition-form-panel">
                    <div class="form-panel-header">
                        <div>
                            <h2>
                                Valeurs nutritionnelles
                            </h2>
                        </div>
                        <span class="panel-status">
                            Pour 100 unités
                        </span>
                    </div>
                    <div class="nutrition-form-grid">
                        <div class="nutrition-field">
                            <label for="g_protein_for_100m">
                                Protéines
                            </label>
                            <div class="input-unit">
                                <input
                                    type="number"
                                    id="g_protein_for_100m"
                                    name="g_protein_for_100m"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= htmlspecialchars($_POST['g_protein_for_100m'] ?? '0') ?>"
                                >
                                <span>g</span>
                            </div>
                        </div>
                        <div class="nutrition-field">
                            <label for="k_calories_for_100m">
                                Calories
                            </label>
                            <div class="input-unit">
                                <input
                                    type="number"
                                    id="k_calories_for_100m"
                                    name="k_calories_for_100m"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= htmlspecialchars($_POST['k_calories_for_100m'] ?? '0') ?>"
                                >
                                <span>kcal</span>
                            </div>
                        </div>
                        <div class="nutrition-field">
                            <label for="g_fat_for_100m">
                                Lipides
                            </label>
                            <div class="input-unit">
                                <input
                                    type="number"
                                    id="g_fat_for_100m"
                                    name="g_fat_for_100m"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= htmlspecialchars($_POST['g_fat_for_100m'] ?? '0') ?>"
                                >
                                <span>g</span>
                            </div>
                        </div>
                        <div class="nutrition-field">
                            <label for="g_saturated_fat_for_100m">
                                Acides gras saturés
                            </label>
                            <div class="input-unit">
                                <input
                                    type="number"
                                    id="g_saturated_fat_for_100m"
                                    name="g_saturated_fat_for_100m"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= htmlspecialchars($_POST['g_saturated_fat_for_100m'] ?? '0') ?>"
                                >
                                <span>g</span>
                            </div>
                        </div>
                        <div class="nutrition-field">
                            <label for="g_fiber_for_100m">
                                Fibres
                            </label>
                            <div class="input-unit">
                                <input
                                    type="number"
                                    id="g_fiber_for_100m"
                                    name="g_fiber_for_100m"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= htmlspecialchars($_POST['g_fiber_for_100m'] ?? '0') ?>"
                                >
                                <span>g</span>
                            </div>
                        </div>
                        <div class="nutrition-field">
                            <label for="g_carbohydrate_for_100m">
                                Glucides
                            </label>
                            <div class="input-unit">
                                <input
                                    type="number"
                                    id="g_carbohydrate_for_100m"
                                    name="g_carbohydrate_for_100m"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= htmlspecialchars($_POST['g_carbohydrate_for_100m'] ?? '0') ?>"
                                >
                                <span>g</span>
                            </div>
                        </div>
                        <div class="nutrition-field">
                            <label for="g_sugar_for_100m">
                                Sucres
                            </label>
                            <div class="input-unit">
                                <input
                                    type="number"
                                    id="g_sugar_for_100m"
                                    name="g_sugar_for_100m"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= htmlspecialchars($_POST['g_sugar_for_100m'] ?? '0') ?>"
                                >
                                <span>g</span>
                            </div>
                        </div>
                        <div class="nutrition-field">
                            <label for="g_salt_for_100m">
                                Sel
                            </label>
                            <div class="input-unit">
                                <input
                                    type="number"
                                    id="g_salt_for_100m"
                                    name="g_salt_for_100m"
                                    min="0"
                                    step="0.01"
                                    required
                                    value="<?= htmlspecialchars($_POST['g_salt_for_100m'] ?? '0') ?>"
                                >
                                <span>g</span>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="form-submit-area">
                    <div class="form-submit-buttons">
                        <a
                            href="../ingredients.php"
                            class="secondary-action"
                        >
                            Annuler
                        </a>
                        <button
                            type="submit"
                            class="primary-action form-submit-button"
                        >
                            Créer l’ingrédient
                        </button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>