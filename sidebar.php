<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="/mealpro/<?php

$currentPage = basename($_SERVER['PHP_SELF']);

$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);

if (preg_match('#^(.*/mealpro)(?:/|$)#', $scriptPath, $matches)) {
    $basePath = $matches[1];
} else {
    $basePath = '/mealpro';
}

function isSidebarActive(string $page, string $currentPage): string
{
    return $page === $currentPage ? 'active' : '';
}

?>

<button
    type="button"
    class="sidebar-mobile-toggle"
    id="sidebarToggle"
    aria-label="Ouvrir le menu"
    aria-expanded="false"
>
    <span></span>
    <span></span>
    <span></span>
</button>

<div
    class="sidebar-overlay"
    id="sidebarOverlay"
></div>


<aside class="sidebar" id="sidebar">

    <!-- LOGO -->

    <div class="sidebar-header">

        <a
            href="<?= $basePath ?>/index.php"
            class="sidebar-brand"
        >

            <div class="sidebar-brand-mark">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="sidebar-brand-text">

                <strong>MEALPRO</strong>

                <span>NUTRITION SYSTEM</span>

            </div>

        </a>

        <button
            type="button"
            class="sidebar-close"
            id="sidebarClose"
            aria-label="Fermer le menu"
        >
            ×
        </button>

    </div>


    <!-- STATUS -->

    <div class="sidebar-system">

        <div class="sidebar-system-status">

            <span class="sidebar-status-dot"></span>

            <span>SYSTEM ONLINE</span>

        </div>

        <span class="sidebar-version">
            v1.0
        </span>

    </div>


    <!-- NAVIGATION -->

    <nav class="sidebar-nav">

        <span class="sidebar-section-label">
            NAVIGATION
        </span>


        <a
            href="<?= $basePath ?>/index.php"
            class="sidebar-link <?= isSidebarActive('index.php', $currentPage) ?>"
        >

            <span class="sidebar-link-icon dashboard-icon">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </span>

            <span class="sidebar-link-text">
                Dashboard
            </span>

            <?php if ($currentPage === 'index.php'): ?>
                <span class="sidebar-active-line"></span>
            <?php endif; ?>

        </a>


        <a
            href="<?= $basePath ?>/meals.php"
            class="sidebar-link <?= isSidebarActive('meals.php', $currentPage) ?>"
        >

            <span class="sidebar-link-icon meals-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>

            <span class="sidebar-link-text">
                Repas
            </span>

            <?php if ($currentPage === 'meals.php'): ?>
                <span class="sidebar-active-line"></span>
            <?php endif; ?>

        </a>


        <a
            href="<?= $basePath ?>/ingredients.php"
            class="sidebar-link <?= isSidebarActive('ingredients.php', $currentPage) ?>"
        >

            <span class="sidebar-link-icon ingredients-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>

            <span class="sidebar-link-text">
                Ingrédients
            </span>

            <?php if ($currentPage === 'ingredients.php'): ?>
                <span class="sidebar-active-line"></span>
            <?php endif; ?>

        </a>


        <a
            href="<?= $basePath ?>/profile/calendar.php"
            class="sidebar-link <?= isSidebarActive('calendar.php', $currentPage) ?>"
        >

            <span class="sidebar-link-icon calendar-icon">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </span>

            <span class="sidebar-link-text">
                Calendrier
            </span>

            <?php if ($currentPage === 'calendar.php'): ?>
                <span class="sidebar-active-line"></span>
            <?php endif; ?>

        </a>


        <a
            href="<?= $basePath ?>/profile/statistics.php"
            class="sidebar-link <?= isSidebarActive('statistics.php', $currentPage) ?>"
        >

            <span class="sidebar-link-icon stats-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>

            <span class="sidebar-link-text">
                Statistiques
            </span>

            <?php if ($currentPage === 'statistics.php'): ?>
                <span class="sidebar-active-line"></span>
            <?php endif; ?>

        </a>


        <span class="sidebar-section-label sidebar-section-spaced">
            COMPTE
        </span>


        <a
            href="<?= $basePath ?>/profile/settings.php"
            class="sidebar-link <?= isSidebarActive('settings.php', $currentPage) ?>"
        >

            <span class="sidebar-link-icon settings-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>

            <span class="sidebar-link-text">
                Paramètres
            </span>

            <?php if ($currentPage === 'settings.php'): ?>
                <span class="sidebar-active-line"></span>
            <?php endif; ?>

        </a>

    </nav>


    <!-- QUICK ACTION -->

    <div class="sidebar-quick">

        <span class="sidebar-section-label">
            ACTION RAPIDE
        </span>

        <a
            href="<?= $basePath ?>/form/addcunsumption.php"
            class="sidebar-add-button"
        >

            <span class="sidebar-add-icon">
                +
            </span>

            <span>
                Ajouter une consommation
            </span>

        </a>

    </div>


    <!-- FOOTER -->

    <div class="sidebar-footer">

        <div class="sidebar-footer-line"></div>

        <div class="sidebar-footer-user">

            <div class="sidebar-user-avatar">
                <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
            </div>

            <div class="sidebar-user-info">

                <span class="sidebar-user-label">
                    CONNECTED USER
                </span>

                <strong>
                    <?= htmlspecialchars($_SESSION['user_name'] ?? 'Utilisateur') ?>
                </strong>

            </div>

        </div>


        <a
            href="<?= $basePath ?>/logout.php"
            class="sidebar-logout"
        >

            <span class="logout-icon">
                ↪
            </span>

            <span>
                Déconnexion
            </span>

        </a>

    </div>

</aside>index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
            <span class="sidebar-icon"></span>
            <span>MEALPRO</span>
        </a>
    </div>
    <nav class="sidebar-nav">
        <a href="/mealpro/profile/calendar.php" class="<?= $currentPage === 'calendar.php' ? 'active' : '' ?>">
            <span class="sidebar-icon"></span>
            <span>CALENDRIER</span>
        </a>
        <a href="/mealpro/profile/statistics.php" class="<?= $currentPage === 'statistics.php' ? 'active' : '' ?>">
            <span class="sidebar-icon"></span>
            <span>STATISTIQUES</span>
        </a>
        <a href="/mealpro/profile/settings.php" class="<?= $currentPage === 'settings.php' ? 'active' : '' ?>">
            <span class="sidebar-icon"></span>
            <span>PARAMÈTRES</span>
        </a>
    </nav>
    
</aside>


<script>
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarClose = document.getElementById('sidebarClose');
const sidebarOverlay = document.getElementById('sidebarOverlay');

function openSidebar() {
    sidebar.classList.add('open');
    sidebarOverlay.classList.add('open');
    sidebarToggle.setAttribute('aria-expanded', 'true');
}

function closeSidebar() {
    sidebar.classList.remove('open');
    sidebarOverlay.classList.remove('open');
    sidebarToggle.setAttribute('aria-expanded', 'false');
}

sidebarToggle?.addEventListener('click', openSidebar);
sidebarClose?.addEventListener('click', closeSidebar);
sidebarOverlay?.addEventListener('click', closeSidebar);

document.querySelectorAll('.sidebar-link').forEach(link => {
    link.addEventListener('click', closeSidebar);
});
</script>