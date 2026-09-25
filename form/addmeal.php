<?php

session_start();
require_once '../protection.php';
require __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../controllers/meal.php';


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
   INGREDIENTS
   ========================================================= */

$ingredients = $pdo
    ->query(
        'SELECT id, name, measure
         FROM ingredient
         ORDER BY id ASC'
    )
    ->fetchAll();


/* =========================================================
   FORMULAIRE
   ========================================================= */

$error = null;

$success = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    $description = trim($_POST['description'] ?? '');

    $nbrPpl = (int) ($_POST['nbr_ppl'] ?? 2);

    $selectedIngredients = $_POST['ingredients'] ?? [];


    if ($name === '') {

        $error = 'Le nom du repas est obligatoire.';

    } elseif (empty($selectedIngredients)) {

        $error = 'Sélectionne au moins un ingrédient.';

    } else {

        $result = createMealController(
            $pdo,
            $name,
            $description,
            $nbrPpl,
            $selectedIngredients,
            $userId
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
        content="width=device-width, initial-scale=1.0"
    >

    <title>MealPro — Nouveau repas</title>
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <link
        rel="stylesheet"
        href="../style.css"
    >

</head>


<body>

    <div class="scanlines"></div>

    <div class="grid-bg"></div>


    <?php require_once '../sidebar.php'; ?>


    <main class="page-with-sidebar meal-form-page">


        <!-- =====================================================
             HEADER
             ===================================================== -->

        <header>

            <div>

                <p>
                    MEALPRO / CREATE
                </p>

                <h1>
                    Nouveau repas
                </h1>

                <p>
                    Créer un repas et définir sa composition
                </p>

            </div>


            <div class="page-status">

                <span class="status-dot"></span>

                SESSION ACTIVE

            </div>

        </header>


        <!-- =====================================================
             NAVIGATION
             ===================================================== -->

        <div class="page-actions">

            <a
                href="../index.php?profile=<?= htmlspecialchars($profile) ?>"
                class="secondary-action"
            >
                ← Dashboard
            </a>


            <a
                href="../meals.php"
                class="secondary-action"
            >
                Voir les repas
            </a>

        </div>


        <!-- =====================================================
             SUCCESS
             ===================================================== -->

        <?php if ($success): ?>

            <section class="form-success">

                <div class="success-icon">
                    ✓
                </div>

                <div>

                    <span class="success-code">
                        OPERATION SUCCESS
                    </span>

                    <h2>
                        Repas créé avec succès
                    </h2>

                    <p>
                        Le nouveau repas a été enregistré
                        dans la base de données.
                    </p>

                </div>


                <div class="success-actions">

                    <a
                        href="../meals.php"
                        class="primary-action"
                    >
                        Voir les repas
                    </a>

                    <a
                        href="../index.php?profile=<?= htmlspecialchars($profile) ?>"
                        class="secondary-action"
                    >
                        Retour au dashboard
                    </a>

                </div>

            </section>


        <?php else: ?>


            <!-- =================================================
                 ERROR
                 ================================================= -->

            <?php if ($error): ?>

                <div class="dashboard-alert">

                    <span>
                        ERROR
                    </span>

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 FORM
                 ================================================= -->

            <form
                method="POST"
                class="meal-form"
            >


                <!-- =============================================
                     GENERAL INFORMATION
                     ============================================= -->

                <section class="form-panel">

                    <div class="form-panel-header">

                        <div>

                            <span class="form-panel-code">
                                01 / GENERAL
                            </span>

                            <h2>
                                Informations du repas
                            </h2>

                        </div>

                        <span class="form-panel-status">
                            REQUIRED
                        </span>

                    </div>


                    <div class="form-fields">


                        <div class="form-field">

                            <label for="meal-name">
                                NOM DU REPAS
                            </label>

                            <input
                                type="text"
                                id="meal-name"
                                name="name"
                                required
                                maxlength="255"
                                placeholder="Ex : Petit-déjeuner"
                                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                            >

                        </div>


                        <div class="form-field">

                            <label for="description">
                                DESCRIPTION
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                maxlength="255"
                                placeholder="Description optionnelle..."
                            ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

                        </div>


                        <div class="form-field form-field-small">

                            <label for="nbr-ppl">
                                NOMBRE DE PERSONNES
                            </label>

                            <input
                                type="number"
                                id="nbr-ppl"
                                name="nbr_ppl"
                                min="1"
                                value="<?= (int) ($_POST['nbr_ppl'] ?? 2) ?>"
                                required
                            >

                        </div>


                    </div>

                </section>


                <!-- =============================================
                     INGREDIENTS
                     ============================================= -->

                <section class="form-panel ingredients-selector-panel">

                    <div class="form-panel-header">

                        <div>

                            <span class="form-panel-code">
                                02 / COMPOSITION
                            </span>

                            <h2>
                                Ingrédients
                            </h2>

                        </div>

                        <span
                            class="ingredient-counter"
                            id="ingredient-counter"
                        >
                            0 SELECTED
                        </span>

                    </div>


                    <div class="ingredient-search-wrapper">

                        <label for="ingredient-search">
                            RECHERCHER UN INGRÉDIENT
                        </label>


                        <div class="ingredient-search-box">

                            <span class="search-symbol">
                                >
                            </span>

                            <input
                                type="search"
                                id="ingredient-search"
                                placeholder="Tapez le nom d'un ingrédient..."
                                autocomplete="off"
                            >

                        </div>

                    </div>


                    <div class="ingredient-selector">


                        <!-- RESULTS -->

                        <div class="ingredient-selector-column">

                            <div class="selector-header">

                                <span>
                                    DATABASE
                                </span>

                                <span>
                                    <?= count($ingredients) ?> ITEMS
                                </span>

                            </div>


                            <div
                                id="ingredient-results"
                                class="ingredient-results"
                            >

                            </div>

                        </div>


                        <!-- SELECTED -->

                        <div class="ingredient-selector-column">

                            <div class="selector-header">

                                <span>
                                    SELECTED
                                </span>

                                <span id="selected-count">
                                    0
                                </span>

                            </div>


                            <div
                                id="selected-ingredients"
                                class="selected-ingredients"
                            >

                            </div>

                        </div>


                    </div>

                </section>


                <!-- =============================================
                     ACTIONS
                     ============================================= -->

                <div class="form-submit-row">

                    <a
                        href="../index.php?profile=<?= htmlspecialchars($profile) ?>"
                        class="secondary-action"
                    >
                        ANNULER
                    </a>


                    <button
                        type="submit"
                        class="primary-action form-submit-button"
                    >
                        CRÉER LE REPAS
                    </button>

                </div>


            </form>


        <?php endif; ?>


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
                CREATE MEAL
            </span>

            <span class="footer-dot"></span>

            <span>
                <?= htmlspecialchars($profileName) ?>
            </span>

        </div>


    </main>


    <script>

        /* =====================================================
           INGREDIENTS
           ===================================================== */

        const ingredients = <?= json_encode(
            $ingredients,
            JSON_UNESCAPED_UNICODE |
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_QUOT |
            JSON_HEX_AMP
        ) ?>;


        const selectedIngredients = {};


        const searchInput =
            document.getElementById('ingredient-search');

        const results =
            document.getElementById('ingredient-results');

        const selected =
            document.getElementById('selected-ingredients');

        const counter =
            document.getElementById('ingredient-counter');

        const selectedCount =
            document.getElementById('selected-count');


        /* =====================================================
           ESCAPE HTML
           ===================================================== */

        function escapeHtml(str) {

            const div = document.createElement('div');

            div.textContent = str ?? '';

            return div.innerHTML;

        }


        /* =====================================================
           UPDATE COUNTER
           ===================================================== */

        function updateCounter() {

            const count =
                Object.keys(selectedIngredients).length;


            counter.textContent =
                `${count} SELECTED`;


            selectedCount.textContent =
                count;

        }


        /* =====================================================
           DISPLAY RESULTS
           ===================================================== */

        function displayResults() {

            if (!results) {
                return;
            }


            const search =
                searchInput.value
                    .toLowerCase()
                    .trim();


            results.innerHTML = '';


            if (!search) {

                results.innerHTML = `

                    <div class="selector-empty">

                        <span class="selector-empty-symbol">
                            >
                        </span>

                        Tapez pour rechercher
                        un ingrédient.

                    </div>

                `;

                return;

            }


            const filtered =
                ingredients.filter(
                    ingredient =>
                        ingredient.name
                            .toLowerCase()
                            .includes(search)
                );


            if (filtered.length === 0) {

                results.innerHTML = `

                    <div class="selector-empty">

                        Aucun ingrédient trouvé.

                    </div>

                `;

                return;

            }


            filtered.forEach(ingredient => {

                const button =
                    document.createElement('button');


                button.type = 'button';

                button.className =
                    'ingredient-result';


                if (selectedIngredients[ingredient.id]) {

                    button.classList.add('is-selected');

                    button.disabled = true;


                    button.innerHTML = `

                        <span class="ingredient-result-name">

                            ${escapeHtml(ingredient.name)}

                        </span>

                        <span class="ingredient-result-check">
                            ✓
                        </span>

                    `;

                } else {

                    button.innerHTML = `

                        <span class="ingredient-result-name">

                            ${escapeHtml(ingredient.name)}

                        </span>

                        <span class="ingredient-result-measure">

                            ${escapeHtml(ingredient.measure)}

                        </span>

                    `;


                    button.addEventListener(
                        'click',
                        () => {

                            selectedIngredients[ingredient.id] = {

                                id: ingredient.id,

                                name: ingredient.name,

                                measure: ingredient.measure,

                                quantity: 100

                            };


                            displaySelected();

                            displayResults();

                        }
                    );

                }


                results.appendChild(button);

            });

        }


        /* =====================================================
           DISPLAY SELECTED
           ===================================================== */

        function displaySelected() {

            if (!selected) {
                return;
            }


            selected.innerHTML = '';


            const list =
                Object.values(selectedIngredients);


            if (list.length === 0) {

                selected.innerHTML = `

                    <div class="selector-empty">

                        <span class="selector-empty-symbol">
                            +
                        </span>

                        Aucun ingrédient sélectionné.

                    </div>

                `;

                updateCounter();

                return;

            }


            list.forEach(ingredient => {

                const row =
                    document.createElement('div');


                row.className =
                    'selected-ingredient';


                row.innerHTML = `

                    <div class="selected-ingredient-info">

                        <span class="selected-ingredient-name">

                            ${escapeHtml(ingredient.name)}

                        </span>

                        <span class="selected-ingredient-measure">

                            ${escapeHtml(ingredient.measure)}

                        </span>

                    </div>


                    <div class="selected-ingredient-controls">

                        <input
                            type="number"
                            class="ingredient-quantity"
                            name="ingredients[${ingredient.id}]"
                            value="${ingredient.quantity}"
                            min="1"
                            aria-label="Quantité de ${escapeHtml(ingredient.name)}"
                        >


                        <span class="quantity-unit">

                            ${escapeHtml(ingredient.measure)}

                        </span>


                        <button
                            type="button"
                            class="remove-ingredient"
                            aria-label="Retirer ${escapeHtml(ingredient.name)}"
                        >
                            ×
                        </button>

                    </div>

                `;


                const quantityInput =
                    row.querySelector('input');


                quantityInput.addEventListener(
                    'input',
                    event => {

                        ingredient.quantity =
                            event.target.value;

                    }
                );


                const removeButton =
                    row.querySelector(
                        '.remove-ingredient'
                    );


                removeButton.addEventListener(
                    'click',
                    () => {

                        delete selectedIngredients[
                            ingredient.id
                        ];


                        displaySelected();

                        displayResults();

                    }
                );


                selected.appendChild(row);

            });


            updateCounter();

        }


        /* =====================================================
           SEARCH
           ===================================================== */

        if (searchInput) {

            searchInput.addEventListener(
                'input',
                displayResults
            );

        }


        /* =====================================================
           INITIAL DISPLAY
           ===================================================== */

        displaySelected();

        displayResults();

    </script>


</body>

</html>