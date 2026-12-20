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
        content="width=device-width, initial-scale=1.0, viewport-fit=cover"
    >
    <title>MealPro · Calendrier</title>
    <link rel="icon" type="image/svg+xml" href="../assets/img/mark.svg">
    <link
        rel="stylesheet"
        href="../style.css?v=2"
    >
</head>
<body>
<?php require_once '../sidebar.php'; ?>
<div class="page-with-sidebar">
    <main class="calendar-page">
        <div class="calendar-topbar">
            <div class="calendar-heading">
                <h1>
                    Calendrier
                </h1>
            </div>
            <div class="calendar-actions">
                <a
                    href="../form/addcunsumption.php?profile=<?= urlencode($_SESSION['user_name']) ?>"
                    class="calendar-action primary"
                >
                    ＋ Ajouter
                </a>
            </div>
        </div>
        <div class="calendar-stats">
            <div class="calendar-stat">
                <span class="calendar-stat-label">
                    Consommations
                </span>
                <span class="calendar-stat-value">
                    <?= $totalConsumptions ?>
                </span>
            </div>
            <div class="calendar-stat">
                <span class="calendar-stat-label">
                    Jours actifs
                </span>
                <span class="calendar-stat-value">
                    <?= $totalDaysConsumed ?>
                </span>
            </div>
        </div>
        <section class="calendar-shell">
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
                </div>
                <a
                    class="month-navigation"
                    href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>"
                    aria-label="Mois suivant"
                >
                    →
                </a>
            </div>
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
                        role="button" tabindex="0" aria-label="<?= $day ?> <?= $monthNames[$month] ?>, <?= count($consumedByDate[$date] ?? []) ?> repas" class="calendar-day <?= $isToday ? 'today' : '' ?>"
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
        <div class="calendar-footer">
            <div class="calendar-legend">
                <span class="legend-dot"></span>
                <span>
                    Consommation enregistrée
                </span>
            </div>
            <span>
                Sélectionnez un jour pour voir ses repas.
            </span>
        </div>
    </main>
</div>
<dialog id="day-menu">
    <div class="panel-heading">
        <h2 id="day-title"></h2>
        <form method="dialog"><button aria-label="Fermer">×</button></form>
    </div>
    <a class="primary-action" id="day-add">＋ Enregistrer un repas</a>
    <div id="day-list"></div>
</dialog>
<template id="event-actions">
    <article>
    <div class="event-info"></div>
    <div class="setting-actions">
    <form method="POST" onsubmit="return confirm('Supprimer cette consommation ?')"
    >
        <input
            type="hidden"
            name="consumption_id"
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
            Supprimer
        </button>
    </form>
    <form
        method="POST"
    >
        <input
            type="hidden"
            name="meal_id"
        >
        <input
            type="hidden"
            name="date"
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
            Dupliquer
        </button>
    </form>
</div>
    </article>
</template>
<script>
const menu = document.getElementById('day-menu');
const list = document.getElementById('day-list');
function openDay(day) {
    const date = day.dataset.date;
    document.getElementById('day-title').textContent =
        new Date(date + 'T12:00:00').toLocaleDateString('fr-FR', {day:'numeric', month:'long', year:'numeric'});
    document.getElementById('day-add').href = '../form/addcunsumption.php?date=' + encodeURIComponent(date);
    list.replaceChildren();
    for (const meal of day.querySelectorAll('.calendar-event')) {
        const row = document.getElementById('event-actions').content.cloneNode(true);
        row.querySelector('.event-info').append(meal.querySelector('.meal-tooltip').cloneNode(true));
        row.querySelector('[name=consumption_id]').value = meal.dataset.consumptionId;
        row.querySelector('[name=meal_id]').value = meal.dataset.mealId;
        row.querySelector('[name=date]').value = date;
        list.append(row);
    }
    if (!list.children.length) list.textContent = 'Aucun repas enregistré.';
    menu.showModal();
}
document.querySelectorAll('.calendar-day[data-date]').forEach(day => {
    for (const type of ['click', 'contextmenu', 'keydown']) {
        day.addEventListener(type, event => {
            if (type === 'keydown' && !['Enter', ' '].includes(event.key)) return;
            event.preventDefault();
            openDay(day);
        });
    }
});
</script>
</body>
</html>
