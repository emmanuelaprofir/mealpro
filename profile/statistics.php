<?php

session_start();

require_once '../config/database.php';
require_once '../functions/meal.php';
require_once '../functions/ingredient.php';
require_once '../functions/user.php';
require_once '../functions/consumed.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {
    session_unset();
    session_destroy();
    header('Location: ../login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

$user_info = getUserById($pdo, $userId);

$proteinTarget = (int) $user_info['g_protein_target_per_day'];
$calorieTarget = (int) $user_info['k_calories_target_per_day'];

$selectedDate = $_GET['date'] ?? date('Y-m-d');

$dateObject = DateTime::createFromFormat('Y-m-d', $selectedDate);

if (!$dateObject || $dateObject->format('Y-m-d') !== $selectedDate) {
    $selectedDate = date('Y-m-d');
}

$consumedMeals = getConsumedMealsByUserId($pdo, $userId);

$todayNutrition = [
    'protein' => 0,
    'calories' => 0,
    'fat' => 0,
    'saturated_fat' => 0,
    'fiber' => 0,
    'carbohydrate' => 0,
    'sugar' => 0,
    'salt' => 0
];

foreach ($consumedMeals as $meal) {

    $date = date(
        'Y-m-d',
        strtotime($meal['date_time'])
    );

    if ($date !== $selectedDate) {
        continue;
    }

    $nutriments = getNutrimentForMeal(
        $pdo,
        (int) $meal['id']
    );

    $todayNutrition['protein'] += (float) $nutriments['g_protein'];
    $todayNutrition['calories'] += (float) $nutriments['k_calories'];
    $todayNutrition['fat'] += (float) $nutriments['g_fat'];
    $todayNutrition['saturated_fat'] += (float) $nutriments['g_saturated_fat'];
    $todayNutrition['fiber'] += (float) $nutriments['g_fiber'];
    $todayNutrition['carbohydrate'] += (float) $nutriments['g_carbohydrate'];
    $todayNutrition['sugar'] += (float) $nutriments['g_sugar'];
    $todayNutrition['salt'] += (float) $nutriments['g_salt'];
}

$proteinPercentage = 0;
$caloriePercentage = 0;

if ($proteinTarget > 0) {
    $proteinPercentage = ($todayNutrition['protein'] / $proteinTarget) * 100;
}

if ($calorieTarget > 0) {
    $caloriePercentage = ($todayNutrition['calories'] / $calorieTarget) * 100;
}

$proteinCirclePercentage = min(100, $proteinPercentage);
$calorieCirclePercentage = min(100, $caloriePercentage);

$currentPage = basename($_SERVER['PHP_SELF']);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Statistiques - Meal API</title>

    <link
        rel="stylesheet"
        href="../style.css"
    >

    <style>

        .stats-date-form {
            margin-bottom: 30px;
        }

        .stats-date-form label {
            display: block;
            margin-bottom: 8px;
        }

        .stats-date-form input {
            padding: 8px;
        }

        .stats-date-form button {
            padding: 8px 15px;
            margin-left: 5px;
        }

        .target-circles {
            display: flex;
            justify-content: center;
            gap: 60px;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .target-circle {
            text-align: center;
        }

        .circle-container {
            position: relative;
            width: 180px;
            height: 180px;
            margin: 0 auto 15px;
        }

        .circle-container svg {
            width: 180px;
            height: 180px;
            transform: rotate(-90deg);
        }

        .circle-background {
            fill: none;
            stroke: #333;
            stroke-width: 10;
        }

        .circle-progress {
            fill: none;
            stroke: #00ff66;
            stroke-width: 10;
            stroke-linecap: round;
            stroke-dasharray: 471;
            stroke-dashoffset: 471;
            transition: stroke-dashoffset 0.5s ease;
        }

        .circle-value {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            width: 100%;
        }

        .circle-value .percentage {
            font-size: 28px;
            font-weight: bold;
        }

        .circle-value .amount {
            font-size: 14px;
        }

        .target-circle h3 {
            margin-bottom: 5px;
        }

        .nutrition-details {
            margin-top: 30px;
        }

    </style>

</head>

<body>

<div class="scanlines"></div>
<div class="grid-bg"></div>

<?php require_once '../sidebar.php'; ?>

<div class="page-with-sidebar">

    <header>

        <div>
            <h1>Statistiques</h1>
            <p>Meal API</p>
        </div>

    </header>

    <main class="settings-container">

        <section class="settings-section">

            <p>Nutrition du jour</p>

            <form
                method="GET"
                class="stats-date-form"
            >

                <label for="date">
                    Choisir une journée
                </label>

                <input
                    type="date"
                    id="date"
                    name="date"
                    value="<?= htmlspecialchars($selectedDate) ?>"
                    max="<?= date('Y-m-d') ?>"
                >

                <button type="submit">
                    Afficher
                </button>

            </form>

            <p>
                Journée du
                <?= htmlspecialchars(
                    date('d/m/Y', strtotime($selectedDate))
                ) ?>
            </p>

            <div class="target-circles">

                <div class="target-circle">

                    <h3>Protéines</h3>

                    <div class="circle-container">

                        <svg viewBox="0 0 180 180">

                            <circle
                                class="circle-background"
                                cx="90"
                                cy="90"
                                r="75"
                            ></circle>

                            <circle
                                class="circle-progress"
                                cx="90"
                                cy="90"
                                r="75"
                                style="stroke-dashoffset: <?= 471 - (471 * $proteinCirclePercentage / 100) ?>;"
                            ></circle>

                        </svg>

                        <div class="circle-value">

                            <?php if ($proteinTarget > 0): ?>

                                <div class="percentage">
                                    <?= round($proteinPercentage) ?>%
                                </div>

                                <div class="amount">
                                    <?= round($todayNutrition['protein'], 1) ?>
                                    /
                                    <?= $proteinTarget ?> g
                                </div>

                            <?php else: ?>

                                <div class="percentage">
                                    -
                                </div>

                                <div class="amount">
                                    Aucun objectif
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                    <?php if ($proteinTarget > 0): ?>

                        <?php if ($proteinPercentage >= 100): ?>

                            <p>Objectif atteint</p>

                        <?php else: ?>

                            <p>
                                Il reste
                                <?= round(
                                    $proteinTarget - $todayNutrition['protein'],
                                    1
                                ) ?>
                                g
                            </p>

                        <?php endif; ?>

                    <?php endif; ?>

                </div>

                <div class="target-circle">

                    <h3>Calories</h3>

                    <div class="circle-container">

                        <svg viewBox="0 0 180 180">

                            <circle
                                class="circle-background"
                                cx="90"
                                cy="90"
                                r="75"
                            ></circle>

                            <circle
                                class="circle-progress"
                                cx="90"
                                cy="90"
                                r="75"
                                style="stroke-dashoffset: <?= 471 - (471 * $calorieCirclePercentage / 100) ?>;"
                            ></circle>

                        </svg>

                        <div class="circle-value">

                            <?php if ($calorieTarget > 0): ?>

                                <div class="percentage">
                                    <?= round($caloriePercentage) ?>%
                                </div>

                                <div class="amount">
                                    <?= round($todayNutrition['calories'], 1) ?>
                                    /
                                    <?= $calorieTarget ?> kcal
                                </div>

                            <?php else: ?>

                                <div class="percentage">
                                    -
                                </div>

                                <div class="amount">
                                    Aucun objectif
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                    <?php if ($calorieTarget > 0): ?>

                        <?php if ($caloriePercentage >= 100): ?>

                            <p>Objectif atteint</p>

                        <?php else: ?>

                            <p>
                                Il reste
                                <?= round(
                                    $calorieTarget - $todayNutrition['calories'],
                                    1
                                ) ?>
                                kcal
                            </p>

                        <?php endif; ?>

                    <?php endif; ?>

                </div>

            </div>

            <div class="nutrition-details">

                <p>
                    Lipides :
                    <?= round($todayNutrition['fat'], 1) ?> g
                </p>

                <p>
                    Acides gras saturés :
                    <?= round($todayNutrition['saturated_fat'], 1) ?> g
                </p>

                <p>
                    Glucides :
                    <?= round($todayNutrition['carbohydrate'], 1) ?> g
                </p>

                <p>
                    Fibres :
                    <?= round($todayNutrition['fiber'], 1) ?> g
                </p>

                <p>
                    Sucres :
                    <?= round($todayNutrition['sugar'], 1) ?> g
                </p>

                <p>
                    Sel :
                    <?= round($todayNutrition['salt'], 1) ?> g
                </p>

            </div>

        </section>

    </main>

</div>

</body>

</html>
