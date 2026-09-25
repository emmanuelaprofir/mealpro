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
        content="width=device-width, initial-scale=1.0"
    >

    <title>Statistiques - MealPro</title>
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <link
        rel="stylesheet"
        href="../style.css"
    >

    <style>

        /* =========================================================
           STATISTICS PAGE
        ========================================================= */

        .statistics-page {
            animation: pageEnter .7s ease both;
        }

        .stats-header {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 30px;
            margin-bottom: 35px;
            padding-bottom: 22px;
        }

        .stats-header::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 1px;
            background: linear-gradient(
                90deg,
                transparent,
                var(--green),
                rgba(0,255,136,.15),
                transparent
            );
            box-shadow: 0 0 15px var(--green-glow);
        }

        .stats-kicker {
            margin: 0 0 8px;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .22em;
            text-transform: uppercase;
        }

        .stats-header h1 {
            margin: 0;
            font-size: clamp(28px, 4vw, 44px);
            letter-spacing: -.03em;
        }

        .stats-header-description {
            margin: 10px 0 0;
            color: var(--text-soft);
            max-width: 620px;
        }

        .stats-status {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            border: 1px solid var(--green-border);
            background: rgba(0,255,136,.035);
            color: var(--green-light);
            font-family: monospace;
            font-size: 11px;
            letter-spacing: .08em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .stats-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 10px var(--green);
            animation: statusPulse 2s ease-in-out infinite;
        }

        /* DATE */

        .stats-date-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-bottom: 28px;
            padding: 20px 22px;
            border: 1px solid var(--green-border);
            background:
                linear-gradient(
                    135deg,
                    rgba(0,255,136,.045),
                    rgba(0,0,0,.12)
                ),
                var(--surface);
            box-shadow: 0 0 25px rgba(0,255,136,.035);
        }

        .stats-date-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stats-date-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border: 1px solid var(--green-border);
            color: var(--green);
            background: rgba(0,255,136,.05);
            font-size: 18px;
        }

        .stats-date-info small {
            display: block;
            margin-bottom: 4px;
            color: var(--text-muted);
            font-family: monospace;
            font-size: 10px;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .stats-date-info strong {
            color: var(--text);
            font-size: 17px;
        }

        .stats-date-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stats-date-form input {
            height: 40px;
            padding: 0 12px;
            border: 1px solid var(--green-border);
            outline: none;
            background: #020604;
            color: var(--text);
            color-scheme: dark;
            font-family: monospace;
        }

        .stats-date-form input:focus {
            border-color: var(--green);
            box-shadow: 0 0 18px var(--green-glow);
        }

        .stats-date-form button {
            position: relative;
            height: 40px;
            padding: 0 17px;
            overflow: hidden;
            border: 1px solid var(--green);
            background: var(--green);
            color: #00150b;
            font-weight: 800;
            cursor: pointer;
            transition: .25s ease;
        }

        .stats-date-form button::after {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-110%);
            background: rgba(255,255,255,.25);
            transition: .35s ease;
        }

        .stats-date-form button:hover::after {
            transform: translateX(110%);
        }

        .stats-date-form button:hover {
            box-shadow: 0 0 25px var(--green-glow);
        }

        /* MAIN TARGETS */

        .stats-targets {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 28px;
        }

        .target-card {
            position: relative;
            overflow: hidden;
            padding: 28px;
            border: 1px solid var(--green-border);
            background:
                radial-gradient(
                    circle at 50% 45%,
                    rgba(0,255,136,.065),
                    transparent 45%
                ),
                var(--surface);
            transition: .35s ease;
            animation: cardReveal .65s ease both;
        }

        .target-card:nth-child(2) {
            animation-delay: .1s;
        }

        .target-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 70%;
            height: 1px;
            background: var(--green);
            box-shadow: 0 0 18px var(--green);
            transition: 1s ease;
        }

        .target-card:hover::before {
            left: 100%;
        }

        .target-card:hover {
            border-color: rgba(0,255,136,.4);
            box-shadow: 0 0 35px rgba(0,255,136,.06);
            transform: translateY(-3px);
        }

        .target-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .target-card-header span {
            color: var(--text-muted);
            font-family: monospace;
            font-size: 10px;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .target-card-header strong {
            color: var(--green);
            font-family: monospace;
            font-size: 11px;
        }

        .target-visual {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .circle-container {
            position: relative;
            width: 220px;
            height: 220px;
        }

        .circle-container svg {
            width: 220px;
            height: 220px;
            transform: rotate(-90deg);
            overflow: visible;
        }

        .circle-background {
            fill: none;
            stroke: rgba(255,255,255,.055);
            stroke-width: 8;
        }

        .circle-progress {
            fill: none;
            stroke: var(--green);
            stroke-width: 8;
            stroke-linecap: round;
            stroke-dasharray: 471;
            transition: stroke-dashoffset 1.2s cubic-bezier(.22,1,.36,1);
            filter: drop-shadow(0 0 7px rgba(0,255,136,.45));
        }

        .circle-progress.complete {
            stroke: var(--green-light);
            filter: drop-shadow(0 0 11px rgba(0,255,136,.8));
        }

        .circle-inner-ring {
            fill: none;
            stroke: rgba(0,255,136,.08);
            stroke-width: 1;
            stroke-dasharray: 2 7;
        }

        .circle-value {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .circle-value .percentage {
            color: var(--green-light);
            font-size: 40px;
            font-weight: 800;
            letter-spacing: -.05em;
            text-shadow: 0 0 20px rgba(0,255,136,.3);
        }

        .circle-value .amount {
            margin-top: 5px;
            color: var(--text-soft);
            font-family: monospace;
            font-size: 12px;
        }

        .target-footer {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid rgba(255,255,255,.055);
            text-align: center;
            color: var(--text-soft);
            font-size: 13px;
        }

        .target-footer.complete {
            color: var(--green-light);
        }

        /* NUTRITION */

        .nutrition-section {
            position: relative;
            overflow: hidden;
            padding: 25px;
            border: 1px solid var(--green-border);
            background: var(--surface);
            animation: cardReveal .7s .2s ease both;
        }

        .nutrition-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .nutrition-section-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .nutrition-section-header span {
            color: var(--text-muted);
            font-family: monospace;
            font-size: 10px;
            letter-spacing: .14em;
        }

        .nutrition-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .nutrition-item {
            position: relative;
            padding: 18px;
            border: 1px solid rgba(0,255,136,.1);
            background: rgba(0,0,0,.18);
            overflow: hidden;
            transition: .25s ease;
        }

        .nutrition-item::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--green);
            box-shadow: 0 0 10px var(--green);
            transition: .35s ease;
        }

        .nutrition-item:hover {
            border-color: rgba(0,255,136,.28);
            background: rgba(0,255,136,.025);
            transform: translateY(-2px);
        }

        .nutrition-item:hover::after {
            width: 100%;
        }

        .nutrition-item-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            font-family: monospace;
            font-size: 10px;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .nutrition-item-dot {
            width: 5px;
            height: 5px;
            background: var(--green);
            box-shadow: 0 0 7px var(--green);
        }

        .nutrition-item-value {
            margin-top: 12px;
            color: var(--text);
            font-size: 25px;
            font-weight: 700;
        }

        .nutrition-item-value span {
            color: var(--text-muted);
            font-family: monospace;
            font-size: 11px;
            font-weight: 400;
        }

        /* FOOTER */

        .stats-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 22px;
            padding: 15px 0;
            color: var(--text-muted);
            font-family: monospace;
            font-size: 10px;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .stats-footer strong {
            color: var(--green-dark);
        }

        /* ANIMATIONS */

        @keyframes cardReveal {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes statusPulse {
            0%, 100% {
                opacity: 1;
                box-shadow: 0 0 8px var(--green);
            }

            50% {
                opacity: .5;
                box-shadow: 0 0 18px var(--green);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {

            .stats-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats-date-panel {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats-targets {
                grid-template-columns: 1fr;
            }

            .nutrition-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

        }

        @media (max-width: 560px) {

            .stats-date-form {
                width: 100%;
            }

            .stats-date-form input {
                flex: 1;
                min-width: 0;
            }

            .nutrition-grid {
                grid-template-columns: 1fr;
            }

            .target-card {
                padding: 20px;
            }

            .nutrition-section {
                padding: 18px;
            }

            .circle-container,
            .circle-container svg {
                width: 190px;
                height: 190px;
            }

            .circle-value .percentage {
                font-size: 34px;
            }

        }

        @media (prefers-reduced-motion: reduce) {

            .statistics-page,
            .target-card,
            .nutrition-section {
                animation: none;
            }

            .circle-progress {
                transition: none;
            }

        }

    </style>

</head>

<body>

<div class="scanlines"></div>
<div class="grid-bg"></div>

<?php require_once '../sidebar.php'; ?>

<div class="page-with-sidebar">

    <main class="statistics-page">

        <!-- HEADER -->

        <header class="stats-header">

            <div>

                <p class="stats-kicker">
                    MEALPRO / ANALYTICS
                </p>

                <h1>Statistiques</h1>

                <p class="stats-header-description">
                    Analysez votre consommation nutritionnelle
                    et suivez vos objectifs quotidiens.
                </p>

            </div>

            <div class="stats-status">

                <span class="stats-status-dot"></span>

                DATA ONLINE

            </div>

        </header>

        <!-- DATE -->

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
                    id="date"
                    name="date"
                    value="<?= htmlspecialchars($selectedDate) ?>"
                    max="<?= date('Y-m-d') ?>"
                >

                <button type="submit">
                    ANALYSER
                </button>

            </form>

        </section>

        <!-- TARGETS -->

        <section class="stats-targets">

            <!-- PROTEIN -->

            <article class="target-card">

                <div class="target-card-header">

                    <span>
                        01 / PROTEIN
                    </span>

                    <strong>
                        TARGET
                    </strong>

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

                                <div class="percentage">
                                    -
                                </div>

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
                        Aucun objectif configuré
                    </div>

                <?php endif; ?>

            </article>

            <!-- CALORIES -->

            <article class="target-card">

                <div class="target-card-header">

                    <span>
                        02 / ENERGY
                    </span>

                    <strong>
                        TARGET
                    </strong>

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

                                <div class="percentage">
                                    -
                                </div>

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
                        Aucun objectif configuré
                    </div>

                <?php endif; ?>

            </article>

        </section>

        <!-- NUTRITION -->

        <section class="nutrition-section">

            <div class="nutrition-section-header">

                <h2>
                    Profil nutritionnel
                </h2>

                <span>
                    DAILY / DATASET
                </span>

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

        <footer class="stats-footer">

            <span>
                MEALPRO / NUTRITION ANALYTICS
            </span>

            <span>
                STATUS :
                <strong>
                    ONLINE
                </strong>
            </span>

        </footer>

    </main>

</div>

</body>

</html>