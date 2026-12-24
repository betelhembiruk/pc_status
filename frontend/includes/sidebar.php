<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;

if (!$user) {
    header("Location: /projects/PC_STATUS/frontend/login.php");
    exit;
}

$role = $user['role'] ?? 'user';

$currentPage = basename($_SERVER['PHP_SELF']);

function isActive($page)
{
    global $currentPage;
    return $currentPage === $page ? 'active' : '';
}
?>

<style>
.sidebar {
    width: 230px;
    min-height: 100vh;
    background: linear-gradient(180deg, #69236c 0%, #4b1a4d 100%);
    color: white;
    padding: 20px 15px;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    overflow-y: auto;
    transition: transform 0.3s ease;
    box-sizing: border-box;
    box-shadow: 4px 0 15px rgba(0, 0, 0, 0.15);
}


.sidebar-brand {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

.sidebar-brand h2 {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.3;
}

.sidebar-brand p {
    margin: 8px 0 0;
    font-size: 12px;
    color: rgba(255,255,255,0.75);
}

.sidebar-section {
    margin: 20px 0 10px;
    padding-left: 10px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(255,255,255,0.65);
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 8px;
    text-decoration: none;
    color: rgba(255,255,255,0.9);
    margin-bottom: 6px;
    transition: all 0.25s ease;
    font-size: 14px;
    font-weight: 500;
}


.sidebar a:hover {
    background: rgba(255,255,255,0.12);
    transform: translateX(4px);
}


.sidebar a.active {
    background: #ffffff;
    color: #69236c;
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}


.sidebar-icon {
    width: 20px;
    text-align: center;
    flex-shrink: 0;
}


.sidebar-user {
    margin-top: 30px;
    padding: 15px;
    border-radius: 10px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.08);
    font-size: 13px;
}

.sidebar-user strong {
    display: block;
    margin-bottom: 4px;
    color: #fff;
}

.sidebar-user small {
    color: rgba(255,255,255,0.75);
    text-transform: capitalize;
}


.sidebar-toggle {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1100;
    background: #69236c;
    color: white;
    border: none;
    padding: 10px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}


.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 999;
}

.sidebar-overlay.show {
    display: block;
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 260px;
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .sidebar-toggle {
        display: block;
    }
}
</style>

<button class="sidebar-toggle" onclick="toggleSidebar()">
    ☰
</button>

<div id="sidebarOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>

<div id="sidebar" class="sidebar">

    <div class="sidebar-brand">
        <h2>Arada District IT</h2>
       
    </div>

    <div class="sidebar-section">Navigation</div>

    <?php if ($role === "admin" || $role === "super_admin"): ?>

        <a href="/projects/PC_STATUS/frontend/pages/dashboard.php"
           class="<?= isActive('dashboard.php') ?>">
            <span class="sidebar-icon">📊</span>
            Dashboard
        </a>

        <a href="/projects/PC_STATUS/frontend/pages/tickets.php"
           class="<?= isActive('tickets.php') ?>">
            <span class="sidebar-icon">🎫</span>
            All Tickets
        </a>

        <a href="/projects/PC_STATUS/frontend/pages/create-tickets.php"
           class="<?= isActive('create-tickets.php') ?>">
            <span class="sidebar-icon">➕</span>
            New Ticket
        </a>

        <?php if ($role === "super_admin"): ?>
            <a href="/projects/PC_STATUS/frontend/pages/users.php"
               class="<?= isActive('users.php') ?>">
                <span class="sidebar-icon">👥</span>
                Users
            </a>
        <?php endif; ?>

    <?php else: ?>

        <a href="/projects/PC_STATUS/frontend/pages/user-dashboard.php"
           class="<?= isActive('user-dashboard.php') ?>">
            <span class="sidebar-icon">📊</span>
            Dashboard
        </a>

        <a href="/projects/PC_STATUS/frontend/pages/tickets.php"
           class="<?= isActive('tickets.php') ?>">
            <span class="sidebar-icon">🎫</span>
            ALL Tickets
        </a>

        <a href="/projects/PC_STATUS/frontend/pages/create-tickets.php"
           class="<?= isActive('create-tickets.php') ?>">
            <span class="sidebar-icon">➕</span>
            New Ticket
        </a>

    <?php endif; ?>

   

</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("open");
    document.getElementById("sidebarOverlay").classList.toggle("show");
}

function closeSidebar() {
    document.getElementById("sidebar").classList.remove("open");
    document.getElementById("sidebarOverlay").classList.remove("show");
}

window.addEventListener("resize", function () {
    if (window.innerWidth > 768) {
        closeSidebar();
    }
});
</script>