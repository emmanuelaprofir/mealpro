<?php

session_start();
require_once '../protection.php';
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

$proteinDashOffset = 471 - (471 * $proteinCirclePercentage / 100);
$calorieDashOffset = 471 - (471 * $calorieCirclePercentage / 100);

$currentPage = basename($_SERVER['PHP_SELF']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, viewport-fit=cover"
    >
    <title>Statistiques - MealPro</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/mark.svg">
    <link
        rel="stylesheet"
        href="../style.css?v=2"
    >
</head>
<body>
<?php require_once '../sidebar.php'; ?>
<div class="page-with-sidebar">
    <main class="statistics-page">
        <header class="stats-header">
            <div>
                <h1>Statistiques</h1>
                <p class="stats-header-description">
                    Analysez votre consommation nutritionnelle
                    et suivez vos objectifs quotidiens.
                </p>
            </div>
        </header>
        <section class="stats-date-panel">
            <div class="stats-date-info">
                <div class="stats-date-icon">
                    ◷
                </div>
                <div>
                    <small>
                        Période analysée
                    </small>
                    <strong>
                        <?= htmlspecialchars(
                            date('d/m/Y', strtotime($selectedDate))
                        ) ?>
                    </strong>
                </div>
            </div>
            <form
                method="GET"
                class="stats-date-form"
            >
                <input
                    type="date"
                    id="date" aria-label="Jour à analyser"
                    name="date"
                    value="<?= htmlspecialchars($selectedDate) ?>"
                    max="<?= date('Y-m-d') ?>"
                >
                <button type="submit">
                    Analyser
                </button>
            </form>
        </section>
        <section class="stats-targets">
            <article class="target-card">
                <div class="target-card-header">
                    <span>
                        Protéines
                    </span>
                </div>
                <div class="target-visual">
                    <div class="circle-container">
                        <svg viewBox="0 0 180 180">
                            <circle
                                class="circle-background"
                                cx="90"
                                cy="90"
                                r="75"
                            ></circle>
                            <circle
                                class="circle-inner-ring"
                                cx="90"
                                cy="90"
                                r="67"
                            ></circle>
                            <circle
                                class="circle-progress <?= $proteinPercentage >= 100 ? 'complete' : '' ?>"
                                cx="90"
                                cy="90"
                                r="75"
                                style="
                                    stroke-dashoffset:
                                    <?= $proteinDashOffset ?>;
                                "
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
                                <div class="percentage"><?= round($todayNutrition['protein'], 1) ?> g</div>
                                <div class="amount">
                                    Aucun objectif
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if ($proteinTarget > 0): ?>
                    <?php if ($proteinPercentage >= 100): ?>
                        <div class="target-footer complete">
                            ✓ Objectif quotidien atteint
                        </div>
                    <?php else: ?>
                        <div class="target-footer">
                            Encore
                            <strong>
                                <?= round(
                                    $proteinTarget - $todayNutrition['protein'],
                                    1
                                ) ?>
                                g
                            </strong>
                            nécessaires
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="target-footer">
                        <a href="settings.php">Définir un objectif →</a>
                    </div>
                <?php endif; ?>
            </article>
            <article class="target-card">
                <div class="target-card-header">
                    <span>
                        Calories
                    </span>
                </div>
                <div class="target-visual">
                    <div class="circle-container">
                        <svg viewBox="0 0 180 180">
                            <circle
                                class="circle-background"
                                cx="90"
                                cy="90"
                                r="75"
                            ></circle>
                            <circle
                                class="circle-inner-ring"
                                cx="90"
                                cy="90"
                                r="67"
                            ></circle>
                            <circle
                                class="circle-progress <?= $caloriePercentage >= 100 ? 'complete' : '' ?>"
                                cx="90"
                                cy="90"
                                r="75"
                                style="
                                    stroke-dashoffset:
                                    <?= $calorieDashOffset ?>;
                                "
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
                                <div class="percentage"><?= round($todayNutrition['calories'], 1) ?> kcal</div>
                                <div class="amount">
                                    Aucun objectif
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if ($calorieTarget > 0): ?>
                    <?php if ($caloriePercentage >= 100): ?>
                        <div class="target-footer complete">
                            ✓ Objectif quotidien atteint
                        </div>
                    <?php else: ?>
                        <div class="target-footer">
                            Encore
                            <strong>
                                <?= round(
                                    $calorieTarget - $todayNutrition['calories'],
                                    1
                                ) ?>
                                kcal
                            </strong>
                            nécessaires
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="target-footer">
                        <a href="settings.php">Définir un objectif →</a>
                    </div>
                <?php endif; ?>
            </article>
        </section>
        <section class="nutrition-section">
            <div class="nutrition-section-header">
                <h2>
                    Profil nutritionnel
                </h2>
                <a href="settings.php">Mes objectifs →</a>
            </div>
            <div class="nutrition-grid">
                <article class="nutrition-item">
                    <div class="nutrition-item-label">
                        <span class="nutrition-item-dot"></span>
                        Lipides
                    </div>
                    <div class="nutrition-item-value">
                        <?= round($todayNutrition['fat'], 1) ?>
                        <span>g</span>
                    </div>
                </article>
                <article class="nutrition-item">
                    <div class="nutrition-item-label">
                        <span class="nutrition-item-dot"></span>
                        Saturés
                    </div>
                    <div class="nutrition-item-value">
                        <?= round($todayNutrition['saturated_fat'], 1) ?>
                        <span>g</span>
                    </div>
                </article>
                <article class="nutrition-item">
                    <div class="nutrition-item-label">
                        <span class="nutrition-item-dot"></span>
                        Glucides
                    </div>
                    <div class="nutrition-item-value">
                        <?= round($todayNutrition['carbohydrate'], 1) ?>
                        <span>g</span>
                    </div>
                </article>
                <article class="nutrition-item">
                    <div class="nutrition-item-label">
                        <span class="nutrition-item-dot"></span>
                        Fibres
                    </div>
                    <div class="nutrition-item-value">
                        <?= round($todayNutrition['fiber'], 1) ?>
                        <span>g</span>
                    </div>
                </article>
                <article class="nutrition-item">
                    <div class="nutrition-item-label">
                        <span class="nutrition-item-dot"></span>
                        Sucres
                    </div>
                    <div class="nutrition-item-value">
                        <?= round($todayNutrition['sugar'], 1) ?>
                        <span>g</span>
                    </div>
                </article>
                <article class="nutrition-item">
                    <div class="nutrition-item-label">
                        <span class="nutrition-item-dot"></span>
                        Sel
                    </div>
                    <div class="nutrition-item-value">
                        <?= round($todayNutrition['salt'], 1) ?>
                        <span>g</span>
                    </div>
                </article>
            </div>
        </section>
    </main>
</div>
</body>
</html>