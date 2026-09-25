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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
     * SUPPRESSION D'UNE CONSOMMATION
     */
    if (isset($_POST['delete_consumption'])) {

        $consumptionId = (int) $_POST['consumption_id'];

        hardDeleteConsumption(
            $pdo,
            $consumptionId
        );

        header(
            'Location: calendar.php?month=' .
            (int) $_POST['month'] .
            '&year=' .
            (int) $_POST['year']
        );

        exit;
    }

    /*
     * AJOUT RAPIDE / DUPLICATION D'UNE CONSOMMATION
     */
    if (isset($_POST['add_consumption'])) {

        $mealId = (int) $_POST['meal_id'];
        $date = $_POST['date'];

        $datetime = $date . ' ' . date('H:i:s');

        createConsumption(
            $pdo,
            (int) $_SESSION['user_id'],
            $mealId,
            $datetime
        );

        header(
            'Location: calendar.php?month=' .
            (int) $_POST['month'] .
            '&year=' .
            (int) $_POST['year']
        );

        exit;
    }
}

/*
 * MOIS ACTUEL
 */
$month = isset($_GET['month'])
    ? (int) $_GET['month']
    : (int) date('m');

$year = isset($_GET['year'])
    ? (int) $_GET['year']
    : (int) date('Y');

/*
 * SÉCURISATION DU MOIS
 */
if ($month < 1) {
    $month = 12;
    $year--;
}

if ($month > 12) {
    $month = 1;
    $year++;
}

/*
 * INFORMATIONS DU MOIS
 */
$firstDay = new DateTime("$year-$month-01");

$daysInMonth = (int) $firstDay->format('t');
$startDay = (int) $firstDay->format('N');

/*
 * MOIS PRÉCÉDENT
 */
$previousMonth = $month - 1;
$previousYear = $year;

if ($previousMonth < 1) {
    $previousMonth = 12;
    $previousYear--;
}

/*
 * MOIS SUIVANT
 */
$nextMonth = $month + 1;
$nextYear = $year;

if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

/*
 * NOMS DES MOIS
 */
$monthNames = [
    1 => 'Janvier',
    2 => 'Février',
    3 => 'Mars',
    4 => 'Avril',
    5 => 'Mai',
    6 => 'Juin',
    7 => 'Juillet',
    8 => 'Août',
    9 => 'Septembre',
    10 => 'Octobre',
    11 => 'Novembre',
    12 => 'Décembre'
];

/*
 * CONSOMMATIONS DU MOIS
 */
$consumed = getConsumedMealsByUserInMonth(
    $pdo,
    (int) $_SESSION['user_id'],
    $month,
    $year
);

/*
 * ORGANISATION PAR DATE
 */
$consumedByDate = [];

foreach ($consumed as $meal) {

    $dateTime = date(
        'Y-m-d',
        strtotime($meal['date_time'])
    );

    if (!isset($consumedByDate[$dateTime])) {
        $consumedByDate[$dateTime] = [];
    }

    $consumedByDate[$dateTime][] = $meal;
}

/*
 * DATE DU JOUR
 */
$today = date('Y-m-d');

/*
 * STATISTIQUES DU MOIS
 */
$totalConsumptions = count($consumed);
$totalDaysConsumed = count($consumedByDate);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>MEALPRO // Calendrier</title>
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <link
        rel="stylesheet"
        href="../style.css"
    >

    <style>

        /* =========================================================
           CALENDAR PAGE
        ========================================================= */

        .calendar-page {
            width: 100%;
            min-height: 100vh;
            padding: 2rem;
            overflow-y: auto;
        }

        /*
         * HEADER
         */

        .calendar-topbar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 1.5rem;
        }

        .calendar-heading {
            display: flex;
            flex-direction: column;
            gap: .35rem;
        }

        .calendar-kicker {
            display: flex;
            align-items: center;
            gap: .7rem;
            color: var(--green);
            font-family: 'Share Tech Mono', monospace;
            font-size: .7rem;
            letter-spacing: .25em;
            text-transform: uppercase;
        }

        .calendar-kicker::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 12px var(--green);
            animation: calendarPulse 1.8s ease-in-out infinite;
        }

        .calendar-heading h1 {
            margin: 0;
            font-family: 'Orbitron', sans-serif;
            font-size: clamp(1.8rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: .08em;
            color: var(--text);
            text-shadow:
                0 0 20px rgba(0, 255, 136, .12);
        }

        .calendar-heading p {
            margin: 0;
            color: var(--text-muted);
            font-family: 'Share Tech Mono', monospace;
            font-size: .75rem;
            letter-spacing: .15em;
        }

        /*
         * ACTIONS
         */

        .calendar-actions {
            display: flex;
            align-items: center;
            gap: .7rem;
            flex-wrap: wrap;
        }

        .calendar-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            min-height: 42px;
            padding: .7rem 1rem;
            border: 1px solid var(--green-border);
            border-radius: 8px;
            background: rgba(0, 255, 136, .035);
            color: var(--text-soft);
            font-family: 'Share Tech Mono', monospace;
            font-size: .72rem;
            letter-spacing: .12em;
            text-decoration: none;
            transition:
                border-color .25s ease,
                color .25s ease,
                background .25s ease,
                transform .25s ease,
                box-shadow .25s ease;
        }

        .calendar-action:hover {
            color: var(--green-light);
            border-color: var(--green);
            background: rgba(0, 255, 136, .08);
            box-shadow:
                0 0 20px rgba(0, 255, 136, .08);
            transform: translateY(-2px);
        }

        .calendar-action.primary {
            color: #00150b;
            background: var(--green);
            border-color: var(--green);
            font-weight: 700;
        }

        .calendar-action.primary:hover {
            color: #00150b;
            box-shadow:
                0 0 25px rgba(0, 255, 136, .25);
        }

        /*
         * STATS
         */

        .calendar-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(150px, 220px));
            gap: .7rem;
            margin-bottom: 1.2rem;
        }

        .calendar-stat {
            position: relative;
            padding: .8rem 1rem;
            border: 1px solid var(--green-border);
            border-radius: 8px;
            background: rgba(5, 14, 9, .72);
            overflow: hidden;
        }

        .calendar-stat::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 35%;
            height: 1px;
            background: var(--green);
            box-shadow: 0 0 10px var(--green);
            animation: statScan 3s ease-in-out infinite;
        }

        .calendar-stat-label {
            display: block;
            margin-bottom: .25rem;
            color: var(--text-muted);
            font-family: 'Share Tech Mono', monospace;
            font-size: .62rem;
            letter-spacing: .16em;
        }

        .calendar-stat-value {
            display: block;
            color: var(--green-light);
            font-family: 'Orbitron', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
        }

        /*
         * CALENDAR CONTAINER
         */

        .calendar-shell {
            position: relative;
            width: 100%;
            border: 1px solid var(--green-border);
            border-radius: 12px;
            background:
                linear-gradient(
                    180deg,
                    rgba(8, 20, 13, .94),
                    rgba(3, 9, 6, .94)
                );
            box-shadow:
                0 20px 60px rgba(0, 0, 0, .25),
                inset 0 1px 0 rgba(255, 255, 255, .015);
            overflow: hidden;
        }

        /*
         * MONTH HEADER
         */

        .calendar-monthbar {
            display: grid;
            grid-template-columns: 48px 1fr 48px;
            align-items: center;
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--green-border);
            background:
                linear-gradient(
                    90deg,
                    rgba(0, 255, 136, .025),
                    rgba(0, 255, 136, .07),
                    rgba(0, 255, 136, .025)
                );
        }

        .month-navigation {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--green-border);
            border-radius: 7px;
            background: transparent;
            color: var(--text-soft);
            font-size: 1.2rem;
            text-decoration: none;
            transition: .25s ease;
        }

        .month-navigation:hover {
            color: var(--green-light);
            border-color: var(--green);
            background: rgba(0, 255, 136, .08);
            box-shadow:
                0 0 18px rgba(0, 255, 136, .1);
        }

        .calendar-month-title {
            text-align: center;
        }

        .calendar-month-title span {
            display: block;
            color: var(--green-light);
            font-family: 'Orbitron', sans-serif;
            font-size: clamp(1rem, 2vw, 1.35rem);
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .calendar-month-title small {
            display: block;
            margin-top: .25rem;
            color: var(--text-muted);
            font-family: 'Share Tech Mono', monospace;
            font-size: .6rem;
            letter-spacing: .2em;
        }

        /*
         * DAYS OF WEEK
         */

        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            border-bottom: 1px solid var(--green-border);
        }

        .calendar-weekday {
            padding: .75rem .5rem;
            color: var(--text-muted);
            font-family: 'Share Tech Mono', monospace;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-align: center;
            text-transform: uppercase;
        }

        .calendar-weekday.weekend {
            color: rgba(93, 255, 174, .42);
        }

        /*
         * GRID
         */

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
        }

        /*
         * DAY
         */

        .calendar-day {
            position: relative;
            min-height: 125px;
            padding: .65rem;
            border-right: 1px solid rgba(0, 255, 136, .08);
            border-bottom: 1px solid rgba(0, 255, 136, .08);
            background:
                linear-gradient(
                    135deg,
                    rgba(0, 255, 136, .008),
                    transparent 55%
                );
            transition:
                background .25s ease,
                box-shadow .25s ease;
            cursor: context-menu;
        }

        .calendar-day:nth-child(7n) {
            border-right: none;
        }

        .calendar-day:hover {
            background:
                linear-gradient(
                    135deg,
                    rgba(0, 255, 136, .045),
                    rgba(0, 255, 136, .01)
                );
            box-shadow:
                inset 0 0 25px rgba(0, 255, 136, .025);
        }

        .calendar-day.empty {
            background: rgba(0, 0, 0, .12);
            cursor: default;
        }

        /*
         * DAY NUMBER
         */

        .calendar-day-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            margin-bottom: .45rem;
            border: 1px solid transparent;
            border-radius: 6px;
            color: var(--text-muted);
            font-family: 'Orbitron', sans-serif;
            font-size: .7rem;
            font-weight: 700;
            transition: .25s ease;
        }

        .calendar-day:hover .calendar-day-number {
            color: var(--green-light);
            border-color: var(--green-border);
            background: rgba(0, 255, 136, .05);
        }

        /*
         * TODAY
         */

        .calendar-day.today {
            background:
                linear-gradient(
                    135deg,
                    rgba(0, 255, 136, .055),
                    rgba(0, 255, 136, .012)
                );
            box-shadow:
                inset 0 0 35px rgba(0, 255, 136, .035);
        }

        .calendar-day.today .calendar-day-number {
            color: #00150b;
            background: var(--green);
            border-color: var(--green);
            box-shadow:
                0 0 15px rgba(0, 255, 136, .2);
            animation: todayGlow 2s ease-in-out infinite;
        }

        /*
         * EVENTS
         */

        .calendar-event {
            position: relative;
            display: flex;
            align-items: center;
            gap: .4rem;
            width: 100%;
            margin-bottom: .35rem;
            padding: .45rem .5rem;
            border: 1px solid rgba(0, 255, 136, .16);
            border-left: 2px solid var(--green);
            border-radius: 5px;
            background:
                linear-gradient(
                    90deg,
                    rgba(0, 255, 136, .09),
                    rgba(0, 255, 136, .025)
                );
            color: var(--green-light);
            font-family: 'Share Tech Mono', monospace;
            font-size: .65rem;
            line-height: 1.2;
            cursor: context-menu;
            overflow: visible;
            transition:
                transform .2s ease,
                border-color .2s ease,
                background .2s ease,
                box-shadow .2s ease;
        }

        .calendar-event::before {
            content: '';
            width: 5px;
            height: 5px;
            flex: 0 0 auto;
            border-radius: 50%;
            background: var(--green);
            box-shadow:
                0 0 8px var(--green);
        }

        .calendar-event:hover {
            z-index: 20;
            transform: translateX(3px);
            border-color: var(--green);
            background:
                linear-gradient(
                    90deg,
                    rgba(0, 255, 136, .16),
                    rgba(0, 255, 136, .045)
                );
            box-shadow:
                0 0 18px rgba(0, 255, 136, .08);
        }

        /*
         * TOOLTIP
         */

        .meal-tooltip {
            position: absolute;
            left: 50%;
            bottom: calc(100% + 9px);
            width: max-content;
            min-width: 150px;
            max-width: 220px;
            padding: .65rem .75rem;
            transform:
                translate(-50%, 5px)
                scale(.96);
            transform-origin: bottom center;
            opacity: 0;
            visibility: hidden;
            border: 1px solid var(--green-border);
            border-radius: 7px;
            background:
                rgba(3, 9, 6, .97);
            color: var(--text-soft);
            font-family: 'Share Tech Mono', monospace;
            font-size: .65rem;
            line-height: 1.7;
            box-shadow:
                0 10px 35px rgba(0, 0, 0, .35),
                0 0 20px rgba(0, 255, 136, .08);
            pointer-events: none;
            transition:
                opacity .2s ease,
                transform .2s ease,
                visibility .2s ease;
            z-index: 100;
        }

        .meal-tooltip::after {
            content: '';
            position: absolute;
            left: 50%;
            top: 100%;
            width: 8px;
            height: 8px;
            transform: translate(-50%, -4px) rotate(45deg);
            background: rgba(3, 9, 6, .97);
            border-right: 1px solid var(--green-border);
            border-bottom: 1px solid var(--green-border);
        }

        .calendar-event:hover .meal-tooltip {
            opacity: 1;
            visibility: visible;
            transform:
                translate(-50%, 0)
                scale(1);
        }

        /*
         * CONTEXT MENU
         */

        .calendar-context-menu {
            display: none;
            position: fixed;
            z-index: 2000;
            min-width: 230px;
            padding: .35rem;
            border: 1px solid var(--green-border);
            border-radius: 9px;
            background:
                rgba(3, 9, 6, .97);
            box-shadow:
                0 20px 50px rgba(0, 0, 0, .45),
                0 0 25px rgba(0, 255, 136, .08);
            backdrop-filter: blur(12px);
            animation: contextAppear .15s ease-out;
        }

        .calendar-context-label {
            padding: .55rem .65rem .4rem;
            color: var(--text-muted);
            font-family: 'Share Tech Mono', monospace;
            font-size: .55rem;
            letter-spacing: .15em;
        }

        .calendar-context-menu form {
            margin: 0;
        }

        .calendar-context-menu button,
        .context-add-button {
            display: flex;
            align-items: center;
            gap: .55rem;
            width: 100%;
            padding: .65rem .7rem;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: var(--text-soft);
            font-family: 'Share Tech Mono', monospace;
            font-size: .68rem;
            letter-spacing: .08em;
            text-align: left;
            cursor: pointer;
            box-sizing: border-box;
            transition:
                background .2s ease,
                color .2s ease;
        }

        .calendar-context-menu button:hover,
        .context-add-button:hover {
            color: var(--green-light);
            background: rgba(0, 255, 136, .08);
        }

        .calendar-context-menu .delete-button:hover {
            color: #ff718d;
            background: rgba(255, 65, 95, .08);
        }

        .context-add-button {
            text-decoration: none;
        }

        /*
         * CONTEXT MENU SEPARATOR
         */

        .context-separator {
            width: calc(100% - 1rem);
            height: 1px;
            margin: .25rem .5rem;
            background: rgba(0, 255, 136, .1);
        }

        /*
         * BOTTOM LEGEND
         */

        .calendar-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1rem;
            color: var(--text-muted);
            font-family: 'Share Tech Mono', monospace;
            font-size: .62rem;
            letter-spacing: .12em;
        }

        .calendar-legend {
            display: flex;
            align-items: center;
            gap: .55rem;
        }

        .legend-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            box-shadow:
                0 0 8px var(--green);
        }

        /*
         * ANIMATIONS
         */

        @keyframes calendarPulse {
            0%,
            100% {
                opacity: 1;
                box-shadow: 0 0 10px var(--green);
            }

            50% {
                opacity: .35;
                box-shadow: 0 0 3px var(--green);
            }
        }

        @keyframes todayGlow {
            0%,
            100% {
                box-shadow:
                    0 0 12px rgba(0, 255, 136, .15);
            }

            50% {
                box-shadow:
                    0 0 22px rgba(0, 255, 136, .3);
            }
        }

        @keyframes statScan {
            0% {
                transform: translateX(0);
                opacity: .35;
            }

            50% {
                transform: translateX(180%);
                opacity: 1;
            }

            100% {
                transform: translateX(0);
                opacity: .35;
            }
        }

        @keyframes contextAppear {
            from {
                opacity: 0;
                transform: scale(.95) translateY(-4px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /*
         * RESPONSIVE
         */

        @media (max-width: 900px) {

            .calendar-page {
                padding: 1.3rem;
            }

            .calendar-topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .calendar-actions {
                width: 100%;
            }

            .calendar-action {
                flex: 1;
            }

            .calendar-day {
                min-height: 105px;
                padding: .45rem;
            }

            .calendar-event {
                font-size: .58rem;
            }
        }

        @media (max-width: 650px) {

            .calendar-page {
                padding: 1rem;
            }

            .calendar-stats {
                grid-template-columns: 1fr 1fr;
            }

            .calendar-monthbar {
                grid-template-columns: 42px 1fr 42px;
                padding: .65rem;
            }

            .month-navigation {
                width: 36px;
                height: 36px;
            }

            .calendar-weekday {
                padding: .6rem .2rem;
                font-size: .52rem;
                letter-spacing: .08em;
            }

            .calendar-day {
                min-height: 90px;
                padding: .3rem;
            }

            .calendar-day-number {
                width: 24px;
                height: 24px;
                font-size: .6rem;
            }

            .calendar-event {
                padding: .3rem;
                font-size: .5rem;
                border-left-width: 1px;
            }

            .calendar-event::before {
                display: none;
            }

            .meal-tooltip {
                display: none !important;
            }

            .calendar-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .calendar-event,
            .calendar-action,
            .month-navigation,
            .calendar-day-number,
            .meal-tooltip {
                transition: none;
            }

            .calendar-kicker::before,
            .calendar-day.today .calendar-day-number,
            .calendar-stat::after {
                animation: none;
            }
        }

    </style>

</head>

<body>

<div class="scanlines"></div>
<div class="grid-bg"></div>

<?php require_once '../sidebar.php'; ?>

<div class="page-with-sidebar">

    <main class="calendar-page">

        <!-- =====================================================
             HEADER
        ====================================================== -->

        <div class="calendar-topbar">

            <div class="calendar-heading">

                <div class="calendar-kicker">
                    MEALPRO // TRACKING SYSTEM
                </div>

                <h1>
                    Calendrier
                </h1>

                <p>
                    // SUIVI DE VOS CONSOMMATIONS
                </p>

            </div>

            <div class="calendar-actions">

                <a
                    href="../index.php"
                    class="calendar-action"
                >
                    ← DASHBOARD
                </a>

                <a
                    href="../form/addcunsumption.php?profile=<?= urlencode($_SESSION['user_name']) ?>"
                    class="calendar-action primary"
                >
                    + CONSOMMATION
                </a>

            </div>

        </div>

        <!-- =====================================================
             STATS
        ====================================================== -->

        <div class="calendar-stats">

            <div class="calendar-stat">

                <span class="calendar-stat-label">
                    CONSOMMATIONS
                </span>

                <span class="calendar-stat-value">
                    <?= $totalConsumptions ?>
                </span>

            </div>

            <div class="calendar-stat">

                <span class="calendar-stat-label">
                    JOURS ACTIFS
                </span>

                <span class="calendar-stat-value">
                    <?= $totalDaysConsumed ?>
                </span>

            </div>

        </div>

        <!-- =====================================================
             CALENDAR
        ====================================================== -->

        <section class="calendar-shell">

            <!-- MONTH NAVIGATION -->

            <div class="calendar-monthbar">

                <a
                    class="month-navigation"
                    href="?month=<?= $previousMonth ?>&year=<?= $previousYear ?>"
                    aria-label="Mois précédent"
                >
                    ←
                </a>

                <div class="calendar-month-title">

                    <span>
                        <?= htmlspecialchars($monthNames[$month]) ?>
                        <?= $year ?>
                    </span>

                    <small>
                        // PERIOD <?= sprintf('%02d', $month) ?>
                    </small>

                </div>

                <a
                    class="month-navigation"
                    href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>"
                    aria-label="Mois suivant"
                >
                    →
                </a>

            </div>

            <!-- DAYS OF WEEK -->

            <div class="calendar-weekdays">

                <div class="calendar-weekday">
                    Lun
                </div>

                <div class="calendar-weekday">
                    Mar
                </div>

                <div class="calendar-weekday">
                    Mer
                </div>

                <div class="calendar-weekday">
                    Jeu
                </div>

                <div class="calendar-weekday">
                    Ven
                </div>

                <div class="calendar-weekday weekend">
                    Sam
                </div>

                <div class="calendar-weekday weekend">
                    Dim
                </div>

            </div>

            <!-- CALENDAR GRID -->

            <div class="calendar-grid">

                <?php for ($i = 1; $i < $startDay; $i++): ?>

                    <div class="calendar-day empty"></div>

                <?php endfor; ?>


                <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>

                    <?php

                    $date = sprintf(
                        '%04d-%02d-%02d',
                        $year,
                        $month,
                        $day
                    );

                    $isToday = $date === $today;

                    ?>

                    <div
                        class="calendar-day <?= $isToday ? 'today' : '' ?>"
                        data-date="<?= htmlspecialchars($date) ?>"
                    >

                        <span class="calendar-day-number">
                            <?= $day ?>
                        </span>


                        <?php if (isset($consumedByDate[$date])): ?>

                            <?php foreach ($consumedByDate[$date] as $meal): ?>

                                <?php

                                $nutriments = getNutrimentForMeal(
                                    $pdo,
                                    (int) $meal['id']
                                );

                                ?>

                                <div
                                    class="calendar-event"
                                    data-consumption-id="<?= (int) $meal['consumption_id'] ?>"
                                    data-meal-id="<?= (int) $meal['id'] ?>"
                                    data-date="<?= htmlspecialchars($date) ?>"
                                >

                                    <?= htmlspecialchars($meal['name']) ?>


                                    <div class="meal-tooltip">

                                        <strong>
                                            <?= htmlspecialchars($meal['name']) ?>
                                        </strong>

                                        <br>

                                        PROTÉINES :
                                        <?= round(
                                            (float) $nutriments['g_protein'],
                                            1
                                        ) ?> g

                                        <br>

                                        CALORIES :
                                        <?= round(
                                            (float) $nutriments['k_calories'],
                                            1
                                        ) ?> kcal

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                <?php endfor; ?>

            </div>

        </section>


        <!-- =====================================================
             FOOTER
        ====================================================== -->

        <div class="calendar-footer">

            <div class="calendar-legend">

                <span class="legend-dot"></span>

                <span>
                    CONSOMMATION ENREGISTRÉE
                </span>

            </div>

            <span>
                CLIC DROIT SUR UNE DATE → ACTIONS
            </span>

        </div>

    </main>

</div>


<!-- =========================================================
     CONTEXT MENU
========================================================== -->

<div
    id="calendar-context-menu"
    class="calendar-context-menu"
>

    <div class="calendar-context-label">
        // MEALPRO ACTIONS
    </div>


    <!-- AJOUTER UNE CONSOMMATION -->

    <a
        href="#"
        id="context-add-consumption"
        class="context-add-button"
    >
        + &nbsp; AJOUTER UNE CONSOMMATION
    </a>


    <!-- SÉPARATEUR -->

    <div
        id="context-event-separator"
        class="context-separator"
    ></div>


    <!-- SUPPRESSION -->

    <form
        method="POST"
        id="context-delete-form"
    >

        <input
            type="hidden"
            name="consumption_id"
            id="context-consumption-id"
        >

        <input
            type="hidden"
            name="month"
            value="<?= $month ?>"
        >

        <input
            type="hidden"
            name="year"
            value="<?= $year ?>"
        >

        <button
            type="submit"
            name="delete_consumption"
            class="delete-button"
        >
            × &nbsp; SUPPRIMER
        </button>

    </form>


    <!-- DUPLICATION -->

    <form
        method="POST"
        id="context-duplicate-form"
    >

        <input
            type="hidden"
            name="meal_id"
            id="context-meal-id"
        >

        <input
            type="hidden"
            name="date"
            id="context-date"
        >

        <input
            type="hidden"
            name="month"
            value="<?= $month ?>"
        >

        <input
            type="hidden"
            name="year"
            value="<?= $year ?>"
        >

        <button
            type="submit"
            name="add_consumption"
        >
            + &nbsp; DUPLIQUER
        </button>

    </form>

</div>


<script>

const contextMenu =
    document.getElementById('calendar-context-menu');

const contextConsumptionId =
    document.getElementById('context-consumption-id');

const contextMealId =
    document.getElementById('context-meal-id');

const contextDate =
    document.getElementById('context-date');

const contextAddConsumption =
    document.getElementById('context-add-consumption');

const contextDeleteForm =
    document.getElementById('context-delete-form');

const contextDuplicateForm =
    document.getElementById('context-duplicate-form');

const contextSeparator =
    document.getElementById('context-event-separator');


/*
 * POSITIONNEMENT DU MENU
 */

function showContextMenu(event) {

    contextMenu.style.display = 'block';

    const menuWidth =
        contextMenu.offsetWidth;

    const menuHeight =
        contextMenu.offsetHeight;

    let x = event.clientX;
    let y = event.clientY;


    if (x + menuWidth > window.innerWidth) {

        x =
            window.innerWidth -
            menuWidth -
            10;

    }


    if (y + menuHeight > window.innerHeight) {

        y =
            window.innerHeight -
            menuHeight -
            10;

    }


    contextMenu.style.left =
        Math.max(10, x) + 'px';

    contextMenu.style.top =
        Math.max(10, y) + 'px';

}


/*
 * CLIC DROIT SUR UNE DATE
 */

document
    .querySelectorAll('.calendar-day:not(.empty)')
    .forEach(day => {

        day.addEventListener(
            'contextmenu',
            function (e) {

                /*
                 * Si le clic vient directement
                 * d'un repas, le handler du repas
                 * prendra le relais.
                 */

                if (
                    e.target.closest('.calendar-event')
                ) {
                    return;
                }


                e.preventDefault();

                const date =
                    this.dataset.date;


                /*
                 * Préparation du lien
                 */

                contextAddConsumption.href =
                    '../form/addcunsumption.php?date=' +
                    encodeURIComponent(date);


                /*
                 * On masque les actions
                 * spécifiques à un repas.
                 */

                contextDeleteForm.style.display =
                    'none';

                contextDuplicateForm.style.display =
                    'none';

                contextSeparator.style.display =
                    'none';


                showContextMenu(e);

            }
        );

    });


/*
 * CLIC DROIT SUR UN REPAS
 */

document
    .querySelectorAll('.calendar-event')
    .forEach(event => {

        event.addEventListener(
            'contextmenu',
            function (e) {

                e.preventDefault();

                e.stopPropagation();


                contextConsumptionId.value =
                    this.dataset.consumptionId;

                contextMealId.value =
                    this.dataset.mealId;

                contextDate.value =
                    this.dataset.date;


                /*
                 * Lien pour ajouter une consommation
                 * à la même date.
                 */

                contextAddConsumption.href =
                    '../form/addcunsumption.php?date=' +
                    encodeURIComponent(
                        this.dataset.date
                    );


                /*
                 * Affichage des actions
                 * spécifiques au repas.
                 */

                contextDeleteForm.style.display =
                    'block';

                contextDuplicateForm.style.display =
                    'block';

                contextSeparator.style.display =
                    'block';


                showContextMenu(e);

            }
        );

    });


/*
 * CLIC SUR AJOUTER UNE CONSOMMATION
 */

contextAddConsumption.addEventListener(
    'click',
    function (e) {

        e.stopPropagation();

    }
);


/*
 * FERMETURE DU MENU
 */

document.addEventListener(
    'click',
    function () {

        contextMenu.style.display =
            'none';

    }
);


/*
 * EMPÊCHE LE CLIC DANS LE MENU
 * DE LE FERMER IMMÉDIATEMENT
 */

contextMenu.addEventListener(
    'click',
    function (event) {

        event.stopPropagation();

    }
);


/*
 * FERMETURE AVEC ESC
 */

document.addEventListener(
    'keydown',
    function (event) {

        if (event.key === 'Escape') {

            contextMenu.style.display =
                'none';

        }

    }
);

</script>

</body>

</html>