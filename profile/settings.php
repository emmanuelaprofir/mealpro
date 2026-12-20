<?php

session_start();
require_once '../protection.php';
require_once '../config/database.php';
require_once '../functions/meal.php';
require_once '../functions/ingredient.php';
require_once '../functions/user.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {
    session_unset();
    session_destroy();
    header('Location: ../login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['update_protein'])) {
        $target = (int) $_POST['protein_target'];
        updateTargetProtein($pdo, $userId, $target);
    }

    if (isset($_POST['delete_protein'])) {
        updateTargetProtein($pdo, $userId, 0);
    }

    if (isset($_POST['update_calorie'])) {
        $target = (int) $_POST['calorie_target'];
        updateTargetCalorie($pdo, $userId, $target);
    }

    if (isset($_POST['delete_calorie'])) {
        updateTargetCalorie($pdo, $userId, 0);
    }
}

$user_info = getUserById($pdo, $userId);

$proteinTarget = (int) $user_info['g_protein_target_per_day'];
$calorieTarget = (int) $user_info['k_calories_target_per_day'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>MealPro — Paramètres</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/mark.svg">
    <link rel="stylesheet" href="../style.css?v=2">
</head>
<body>
<?php require_once '../sidebar.php'; ?>
<div class="page-with-sidebar">
    <header class="page-header">
        <div>
            <h1>Paramètres</h1>
            <p class="page-subtitle">
                Configurez vos objectifs nutritionnels.
            </p>
        </div>
    </header>
    <main class="settings-page">
        <div class="settings-heading">
            <div>
                <h2>
                    Objectifs quotidiens
                </h2>
            </div>
        </div>
        <section class="settings-grid">
            <article class="setting-card">
                <div class="setting-top">
                    <div class="setting-symbol">
                        P
                    </div>
                    <div class="setting-name">
                        <h3>Protéines</h3>
                    </div>
                </div>
                <div class="setting-main">
                    <?php if ($proteinTarget > 0): ?>
                        <span class="setting-number">
                            <?= htmlspecialchars($proteinTarget) ?>
                        </span>
                        <span class="setting-unit">
                            g / jour
                        </span>
                    <?php else: ?>
                        <span class="setting-number empty">
                            —
                        </span>
                        <span class="setting-unit">
                            non défini
                        </span>
                    <?php endif; ?>
                </div>
                <div class="setting-line"></div>
                <div class="setting-actions">
                    <button
                        type="button"
                        class="setting-btn setting-btn-main"
                        onclick="toggleForm('protein-form')"
                    >
                        Modifier
                    </button>
                    <?php if ($proteinTarget > 0): ?>
                        <form method="POST">
                            <button
                                type="submit"
                                name="delete_protein"
                                class="setting-btn setting-btn-danger"
                                onclick="return confirm('Supprimer l’objectif protéines ?');"
                            >
                                Supprimer
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
                <form
                    method="POST"
                    id="protein-form"
                    class="setting-edit"
                >
                    <div class="edit-title">
                        <span>Protéines (g)</span>
                        <button
                            type="button"
                            onclick="toggleForm('protein-form')"
                            class="edit-close" aria-label="Fermer"
                        >
                            ×
                        </button>
                    </div>
                    <div class="edit-input">
                        <input
                            type="number"
                            name="protein_target" aria-label="Objectif quotidien"
                            min="0"
                            step="1"
                            value="<?= htmlspecialchars($proteinTarget) ?>"
                            required
                        >
                        <span>g / jour</span>
                    </div>
                    <button
                        type="submit"
                        name="update_protein"
                        class="edit-save"
                    >
                        Enregistrer
                    </button>
                </form>
            </article>
            <article class="setting-card">
                <div class="setting-top">
                    <div class="setting-symbol calorie">
                        C
                    </div>
                    <div class="setting-name">
                        <h3>Calories</h3>
                    </div>
                </div>
                <div class="setting-main">
                    <?php if ($calorieTarget > 0): ?>
                        <span class="setting-number">
                            <?= htmlspecialchars($calorieTarget) ?>
                        </span>
                        <span class="setting-unit">
                            kcal / jour
                        </span>
                    <?php else: ?>
                        <span class="setting-number empty">
                            —
                        </span>
                        <span class="setting-unit">
                            non défini
                        </span>
                    <?php endif; ?>
                </div>
                <div class="setting-line"></div>
                <div class="setting-actions">
                    <button
                        type="button"
                        class="setting-btn setting-btn-main"
                        onclick="toggleForm('calorie-form')"
                    >
                        Modifier
                    </button>
                    <?php if ($calorieTarget > 0): ?>
                        <form method="POST">
                            <button
                                type="submit"
                                name="delete_calorie"
                                class="setting-btn setting-btn-danger"
                                onclick="return confirm('Supprimer l’objectif calories ?');"
                            >
                                Supprimer
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
                <form
                    method="POST"
                    id="calorie-form"
                    class="setting-edit"
                >
                    <div class="edit-title">
                        <span>Calories (kcal)</span>
                        <button
                            type="button"
                            onclick="toggleForm('calorie-form')"
                            class="edit-close" aria-label="Fermer"
                        >
                            ×
                        </button>
                    </div>
                    <div class="edit-input">
                        <input
                            type="number"
                            name="calorie_target" aria-label="Objectif quotidien"
                            min="0"
                            step="1"
                            value="<?= htmlspecialchars($calorieTarget) ?>"
                            required
                        >
                        <span>kcal / jour</span>
                    </div>
                    <button
                        type="submit"
                        name="update_calorie"
                        class="edit-save"
                    >
                        Enregistrer
                    </button>
                </form>
            </article>
        </section>
    <a class="secondary-action signout" href="../logout.php">Déconnexion</a>
    </main>
</div>
<script>
function toggleForm(formId) {
    const form = document.getElementById(formId);
    if (!form) {
        return;
    }
    form.classList.toggle('is-open');
}
</script>
</body>
</html>