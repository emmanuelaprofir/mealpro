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

$currentPage = basename($_SERVER['PHP_SELF']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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

$month = isset($_GET['month'])
    ? (int) $_GET['month']
    : (int) date('m');

$year = isset($_GET['year'])
    ? (int) $_GET['year']
    : (int) date('Y');

if ($month < 1) {
    $month = 12;
    $year--;
}

if ($month > 12) {
    $month = 1;
    $year++;
}

$firstDay = new DateTime("$year-$month-01");
$daysInMonth = (int) $firstDay->format('t');
$startDay = (int) $firstDay->format('N');

$previousMonth = $month - 1;
$previousYear = $year;

if ($previousMonth < 1) {
    $previousMonth = 12;
    $previousYear--;
}

$nextMonth = $month + 1;
$nextYear = $year;

if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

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

$consumed = getConsumedMealsByUserInMonth(
    $pdo,
    (int) $_SESSION['user_id'],
    $month,
    $year
);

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
?>
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Calendrier - Meal API</title>

    <link
        rel="stylesheet"
        href="../style.css"
    >

    <style>

        .calendar-event {
            position: relative;
            cursor: pointer;
        }

        .meal-tooltip {
            display: none;
            position: absolute;
            left: 50%;
            bottom: calc(100% + 8px);
            transform: translateX(-50%);
            background: #111;
            color: #fff;
            border: 1px solid #00ff66;
            padding: 8px 12px;
            border-radius: 4px;
            white-space: nowrap;
            z-index: 1000;
            font-size: 13px;
            box-shadow: 0 0 10px rgba(0, 255, 102, 0.3);
        }

        .meal-tooltip::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 5px;
            border-style: solid;
            border-color: #00ff66 transparent transparent transparent;
        }

        .calendar-event:hover .meal-tooltip {
            display: block;
        }

        .calendar-context-menu {
            display: none;
            position: fixed;
            z-index: 2000;
            min-width: 150px;
            background: #111;
            border: 1px solid #00ff66;
            box-shadow: 0 0 15px rgba(0, 255, 102, 0.3);
        }

        .calendar-context-menu form {
            margin: 0;
        }

        .calendar-context-menu button {
            display: block;
            width: 100%;
            padding: 10px 15px;
            background: transparent;
            color: white;
            border: none;
            text-align: left;
            cursor: pointer;
        }

        .calendar-context-menu button:hover {
            background: #00ff66;
            color: #000;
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
            <h1>Calendrier</h1>
            <p>Meal API</p>
        </div>

    </header>

    <div class="calendar">

        <div class="calendar-header">

            <a href="?month=<?= $previousMonth ?>&year=<?= $previousYear ?>">
                <button type="button">←</button>
            </a>

            <h2>
                <?= $monthNames[$month] ?> <?= $year ?>
            </h2>

            <a href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>">
                <button type="button">→</button>
            </a>

        </div>

        <div class="calendar-grid">

            <div class="calendar-day-name">Lun</div>
            <div class="calendar-day-name">Mar</div>
            <div class="calendar-day-name">Mer</div>
            <div class="calendar-day-name">Jeu</div>
            <div class="calendar-day-name">Ven</div>
            <div class="calendar-day-name">Sam</div>
            <div class="calendar-day-name">Dim</div>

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
                ?>

                <div class="calendar-day">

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

                                    <?= round(
                                        (float) $nutriments['g_protein'],
                                        1
                                    ) ?> g de prot

                                    <br>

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

    </div>

</div>

<div
    id="calendar-context-menu"
    class="calendar-context-menu"
>

    <form method="POST">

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
        >
            Supprimer
        </button>

    </form>

    <form method="POST">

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
            Ajouter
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

document.querySelectorAll('.calendar-event').forEach(event => {

    event.addEventListener('contextmenu', function(e) {

        e.preventDefault();

        contextConsumptionId.value =
            this.dataset.consumptionId;

        contextMealId.value =
            this.dataset.mealId;

        contextDate.value =
            this.dataset.date;

        contextMenu.style.display = 'block';

        contextMenu.style.left =
            e.clientX + 'px';

        contextMenu.style.top =
            e.clientY + 'px';

    });

});

document.addEventListener('click', function() {

    contextMenu.style.display = 'none';

});

</script>

</body>

</html>
