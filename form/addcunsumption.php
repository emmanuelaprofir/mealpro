<?php

session_start();
require_once '../protection.php';
require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/meal.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {

    header('Location: ../login.php');

    exit;
}

$userId = (int) $_SESSION['user_id'];

$profileName = $_SESSION['user_name'];

$profile =
    $_GET['profile']
    ?? $_POST['profile']
    ?? '';

$meals = getAllMeals($pdo);

$error = null;

$success = false;


/* =========================================================
   AJOUT D'UNE CONSOMMATION
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $mealId =
        (int) ($_POST['meal_id'] ?? 0);

    $date =
        trim($_POST['date'] ?? '');

    $time =
        trim($_POST['time'] ?? '');


    if ($mealId <= 0) {

        $error =
            'Veuillez sélectionner un repas.';

    } elseif ($date === '') {

        $error =
            'Veuillez sélectionner une date.';

    } elseif ($time === '') {

        $error =
            'Veuillez sélectionner une heure.';

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT id
                 FROM meal
                 WHERE id = :id"
            );

            $stmt->execute([
                'id' => $mealId
            ]);

            $meal =
                $stmt->fetch(PDO::FETCH_ASSOC);


            if (!$meal) {

                throw new Exception(
                    "Le repas sélectionné n'existe pas."
                );

            }


            $dateTime =
                $date . ' ' . $time . ':00';


            $stmt = $pdo->prepare(
                "INSERT INTO consumed
                    (id_user, id_meal, date_time)
                 VALUES
                    (:id_user, :id_meal, :date_time)"
            );

            $stmt->execute([

                'id_user' => $userId,

                'id_meal' => $mealId,

                'date_time' => $dateTime

            ]);


            $success = true;


        } catch (Throwable $e) {

            $error =
                $e->getMessage();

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
    <title>
        MealPro — Enregistrer un repas
    </title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/mark.svg">
    <link
        rel="stylesheet"
        href="../style.css?v=2"
    >
</head>
<body>
    <?php require_once '../sidebar.php'; ?>
    <main class="page-with-sidebar consumption-form-page">
        <header>
            <a class="back" href="../profile/calendar.php">← Calendrier</a>
            <h1>Enregistrer un repas</h1>
        </header>
        <?php if ($success): ?>
            <section class="form-result success-result">
                <div class="result-icon">
                    ✓
                </div>
                <div>
                    <h2>
                        Consommation ajoutée
                    </h2>
                    <p>
                        Le repas a été enregistré dans votre calendrier.
                    </p>
                </div>
                <div class="result-actions">
                    <a
                        href="../profile/calendar.php"
                        class="primary-action"
                    >
                        Voir le calendrier
                    </a>
                    <a
                        href="addcunsumption.php"
                        class="secondary-action"
                    >
                        Ajouter une autre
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
                class="consumption-form"
            >
                <input
                    type="hidden"
                    name="profile"
                    value="<?= htmlspecialchars($profile) ?>"
                >
                <section class="form-panel">
                    <div class="form-panel-header">
                        <div>
                            <h2>
                                Quel repas ?
                            </h2>
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="meal_id">
                            Repas
                        </label>
                        <select
                            id="meal_id"
                            name="meal_id"
                            required
                        >
                            <option value="">
                                — Sélectionner un repas —
                            </option>
                            <?php foreach ($meals as $meal): ?>
                                <option
                                    value="<?= (int) $meal['id'] ?>"
                                    <?= (
                                        (int) ($_POST['meal_id'] ?? $_GET['meal_id'] ?? 0)
                                        === (int) $meal['id']
                                    ) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars(
                                        $meal['name']
                                    ) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (empty($meals)): ?>
                        <div class="form-info">
                            <span class="status-dot"></span>
                            Aucun repas disponible.
                            <a href="addmeal.php">
                                Créer un repas
                            </a>
                        </div>
                    <?php endif; ?>
                </section>
                <section class="form-panel">
                    <div class="form-panel-header">
                        <div>
                            <h2>
                                Date et heure
                            </h2>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="date">
                                Date
                            </label>
                            <input
                                type="date"
                                id="date"
                                name="date"
                                required
                                value="<?= htmlspecialchars(
                                    $_POST['date']
                                    ?? $_GET['date']
                                    ?? date('Y-m-d')
                                ) ?>"
                            >
                        </div>
                        <div class="form-field">
                            <label for="time">
                                Heure
                            </label>
                            <input
                                type="time"
                                id="time"
                                name="time"
                                required
                                value="<?= htmlspecialchars(
                                    $_POST['time']
                                    ?? date('H:i')
                                ) ?>"
                            >
                        </div>
                    </div>
                </section>
                <section class="consumption-preview">
                    <div class="preview-header">
                    </div>
                    <div class="preview-content">
                        <div>
                            <span>
                                Aperçu
                            </span>
                            <p id="consumption-preview-text">
                                Sélectionnez un repas pour continuer.
                            </p>
                        </div>
                    </div>
                </section>
                <div class="form-submit-area">
                    <div class="form-submit-buttons">
                        <a
                            href="../profile/calendar.php"
                            class="secondary-action"
                        >
                            Annuler
                        </a>
                        <button
                            type="submit"
                            class="primary-action form-submit-button"
                        >
                            Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </main>
    <script>
        const mealSelect =
            document.getElementById('meal_id');
        const previewText =
            document.getElementById(
                'consumption-preview-text'
            );
        if (mealSelect && previewText) {
            function updatePreview() {
                const selectedOption =
                    mealSelect.options[
                        mealSelect.selectedIndex
                    ];
                if (!mealSelect.value) {
                    previewText.textContent =
                        'Sélectionnez un repas pour continuer.';
                    return;
                }
                previewText.textContent =
                    selectedOption.textContent.trim()
                    + ' sera enregistré comme consommation.';
            }
            mealSelect.addEventListener(
                'change',
                updatePreview
            );
            updatePreview();
        }
    </script>
</body>
</html>