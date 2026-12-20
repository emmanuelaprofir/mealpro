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
        content="width=device-width, initial-scale=1.0, viewport-fit=cover"
    >
    <title>MealPro — Nouveau repas</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/mark.svg">
    <link
        rel="stylesheet"
        href="../style.css?v=2"
    >
</head>
<body>
    <?php require_once '../sidebar.php'; ?>
    <main class="page-with-sidebar meal-form-page">
        <header>
            <a class="back" href="../meals.php">← Repas</a>
            <h1>Nouveau repas</h1>
        </header>
        <?php if ($success): ?>
            <section class="form-success">
                <div class="success-icon">
                    ✓
                </div>
                <div>
                    <h2>
                        Repas créé avec succès
                    </h2>
                    <p>
                        Retrouvez ce repas dans votre liste.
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
                        Retour à l’accueil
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
                class="meal-form"
            >
                <section class="form-panel">
                    <div class="form-panel-header">
                        <div>
                            <h2>
                                Informations du repas
                            </h2>
                        </div>
                    </div>
                    <div class="form-fields">
                        <div class="form-field">
                            <label for="meal-name">
                                Nom du repas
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
                                Description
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
                                Nombre de personnes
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
                <section class="form-panel ingredients-selector-panel">
                    <div class="form-panel-header">
                        <div>
                            <h2>
                                Ingrédients
                            </h2>
                        </div>
                        <span
                            class="ingredient-counter"
                            id="ingredient-counter"
                        >
                            0
                        </span>
                    </div>
                    <div class="ingredient-search-wrapper">
                        <label for="ingredient-search">
                            Rechercher un ingrédient
                        </label>
                        <div class="ingredient-search-box">
                            <input
                                type="search"
                                id="ingredient-search"
                                placeholder="Tapez le nom d'un ingrédient..."
                                autocomplete="off"
                            >
                        </div>
                    </div>
                    <div class="ingredient-selector">
                        <div class="ingredient-selector-column">
                            <div class="selector-header">
                                <span>
                                    Catalogue
                                </span>
                                <span>
                                    <?= count($ingredients) ?>
                                </span>
                            </div>
                            <div
                                id="ingredient-results"
                                class="ingredient-results"
                            >
                            </div>
                        </div>
                        <div class="ingredient-selector-column">
                            <div class="selector-header">
                                <span>
                                    Sélection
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
                <div class="form-submit-row">
                    <a
                        href="../index.php?profile=<?= htmlspecialchars($profile) ?>"
                        class="secondary-action"
                    >
                        Annuler
                    </a>
                    <button
                        type="submit"
                        class="primary-action form-submit-button"
                    >
                        Créer le repas
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </main>
    <script>
        /* =====================================================
           Ingredients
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
           Escape html
           ===================================================== */
        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str ?? '';
            return div.innerHTML.replaceAll('"', '&quot;');
        }
        /* =====================================================
           Update counter
           ===================================================== */
        function updateCounter() {
            const count =
                Object.keys(selectedIngredients).length;
            counter.textContent =
                `${count}`;
            selectedCount.textContent =
                count;
        }
        /* =====================================================
           Display results
           ===================================================== */
        function displayResults() {
            if (!results) {
                return;
            }
            const normalize = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
            const search = normalize(searchInput.value.trim());
            results.innerHTML = '';
            const filtered =
                ingredients.filter(
                    ingredient =>
                        normalize(ingredient.name).includes(search)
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
                            searchInput.value = '';
                            displaySelected();
                            displayResults();
                        }
                    );
                }
                results.appendChild(button);
            });
        }
        /* =====================================================
           Display selected ingredients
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
           Search
           ===================================================== */
        if (searchInput) {
            searchInput.addEventListener(
                'input',
                displayResults
            );
        }
        /* =====================================================
           Initial display
           ===================================================== */
        displaySelected();
        displayResults();
    </script>
</body>
</html>