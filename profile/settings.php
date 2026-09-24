<?php

session_start();
require_once '../config/database.php';
require_once '../functions/meal.php';
require_once '../functions/ingredient.php';
require_once '../functions/user.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {
    session_unset();
    session_destroy();

    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_protein'])) {
        $target = (int) $_POST['protein_target'];
        updateTargetProtein($pdo, $_SESSION['user_id'], $target);
    }
    if (isset($_POST['delete_protein'])) {
        updateTargetProtein($pdo, $_SESSION['user_id'], 0);
    }
    if (isset($_POST['update_calorie'])) {
        $target = (int) $_POST['calorie_target'];
        updateTargetCalorie($pdo, $_SESSION['user_id'], $target);
    }
    if (isset($_POST['delete_calorie'])) {
        updateTargetCalorie($pdo, $_SESSION['user_id'], 0);
    }
}

$user_info = getUserById($pdo, $_SESSION['user_id']);
$proteinTarget = (int) $user_info['g_protein_target_per_day'];
$calorieTarget = (int) $user_info['k_calories_target_per_day'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal API</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="scanlines"></div>
<div class="grid-bg"></div>
<?php require_once '../sidebar.php'; ?>

<div class="page-with-sidebar">
<header>

<main class="settings-container">

    <section class="settings-section">
        <h2>Objectifs nutritionnels</h2>

        <div class="setting-item">
            <div class="setting-info">
                <p>Protéines</p>

                <?php if ($proteinTarget > 0): ?>
                    <p>
                        <?= htmlspecialchars($proteinTarget) ?> g / jour
                    </p>
                <?php else: ?>
                    <p>Aucun objectif défini</p>
                <?php endif; ?>
            </div>

            <div class="setting-actions">

                <button
                    type="button"
                    onclick="toggleForm('protein-form')"
                >
                    Modifier
                </button>

                <?php if ($proteinTarget > 0): ?>
                    <form method="POST" style="display: inline;">
                        <button
                            type="submit"
                            name="delete_protein"
                            onclick="return confirm('Supprimer l’objectif p ?');"
                        >
                            Supprimer
                        </button>
                    </form>
                <?php endif; ?>

            </div>

            <form
                method="POST"
                id="protein-form"
                class="target-form"
                style="display: none;"
            >
                <label for="protein_target">
                    Nouvel objectif (g / jour)
                </label>

                <input
                    type="number"
                    id="protein_target"
                    name="protein_target"
                    min="0"
                    step="1"
                    value="<?= htmlspecialchars($proteinTarget) ?>"
                    required
                >

                <button type="submit" name="update_protein">
                    Enregistrer
                </button>
                <button
                    type="button"
                    onclick="toggleForm('protein-form')"
                >
                    Annuler
                </button>
            </form>
        </div>

        <div class="setting-item">
            <div class="setting-info">
                <p>Calories</p>

                <?php if ($calorieTarget > 0): ?>
                    <p>
                        <?= htmlspecialchars($calorieTarget) ?> kcal / jour
                    </p>
                <?php else: ?>
                    <p>Aucun objectif défini</p>
                <?php endif; ?>
            </div>

            <div class="setting-actions">

                <button
                    type="button"
                    onclick="toggleForm('calorie-form')"
                >
                    Modifier
                </button>

                <?php if ($calorieTarget > 0): ?>
                    <form method="POST" style="display: inline;">
                        <button
                            type="submit"
                            name="delete_calorie"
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
                class="target-form"
                style="display: none;"
            >
                <label for="calorie_target">
                    Nouvel objectif (kcal / jour)
                </label>

                <input
                    type="number"
                    id="calorie_target"
                    name="calorie_target"
                    min="0"
                    step="1"
                    value="<?= htmlspecialchars($calorieTarget) ?>"
                    required
                >

                <button type="submit" name="update_calorie">
                    Enregistrer
                </button>

                <button
                    type="button"
                    onclick="toggleForm('calorie-form')"
                >
                    Annuler
                </button>
            </form>
        </div>

    </section>

</main>

</div> 
<script> function toggleForm(formId) { const form = document.getElementById(formId);
 if (form.style.display === 'none') { form.style.display = 'block';

  } else { form.style.display = 'none';

   } } 
</script> 
</body> 
</html>