<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION["user"] ?? null;

if (!$user) {
    header("Location: /projects/PC_STATUS/frontend/login.php");
    exit;
}
?>

<style>
.navbar {
    height: 90px;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-bottom: 1px solid #e5e7eb;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);

    position: fixed;
    top: 0;
    right: 0;
    left: 230px;
    z-index: 1000;

    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 25px;
    box-sizing: border-box;

    animation: slideDown 0.4s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.nav-left {
    display: flex;
    align-items: center;
}

.nav-logo {
    width: 300px;
    margin-bottom:15px;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.nav-logo:hover {
    transform: scale(1.03);
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 14px;
}

.avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #95298e, #69236c);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 16px;
    box-shadow: 0 4px 10px rgba(149, 41, 142, 0.25);
    flex-shrink: 0;
}

.user-info {
    line-height: 1.3;
    animation: fadeIn 0.5s ease;
}

.user-info strong {
    display: block;
    font-size: 14px;
    color: #111827;
}

.user-info small {
    color: #6b7280;
    text-transform: capitalize;
    font-size: 12px;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateX(10px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.logout-btn {
    background: linear-gradient(135deg, #95298e, #69236c);
    color: white;
    border: none;
    padding: 9px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    transition: all 0.25s ease;
    box-shadow: 0 4px 10px rgba(149, 41, 142, 0.2);
}

.logout-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(149, 41, 142, 0.3);
}

.logout-btn:active {
    transform: translateY(0);
}

@media (max-width: 768px) {
    .navbar {
        left: 0;
        height: 80px;
        padding: 0 15px;
    }

    .nav-logo {
        height: 85px;
        width:300px
    }

    .user-info {
        display: none;
    }

    .avatar {
        width: 38px;
        height: 38px;
        font-size: 14px;
    }

    .logout-btn {
        padding: 8px 12px;
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .navbar {
        height: 70px;
        padding: 0 10px;
    }

    .nav-logo {
        height: 45px;
        max-width: 160px;
    }

    .nav-right {
        gap: 8px;
    }

    .avatar {
        width: 34px;
        height: 34px;
        font-size: 12px;
    }

    .logout-btn {
        padding: 7px 10px;
        font-size: 11px;
    }
}
</style>

<div class="navbar">

    <div class="nav-left">
        <img
            src="/projects/PC_STATUS/frontend/assets/images/logo.png"
            alt="Logo"
            class="nav-logo"
        >
    </div>

    <div class="nav-right">

        <div class="avatar">
            <?= strtoupper(substr($user["full_name"], 0, 1)) ?>
        </div>

        <div class="user-info">
            <strong><?= htmlspecialchars($user["full_name"]) ?></strong>
            <small><?= htmlspecialchars($user["role"]) ?></small>
        </div>

        <button class="logout-btn" onclick="logout()">
            Logout
        </button>

    </div>
</div>

<script>
function logout() {
    if (!confirm("Are you sure you want to log out?")) {
        return;
    }

    fetch("/projects/PC_STATUS/backend/api/auth/logout.php")
        .then(() => {
            window.location.href = "/projects/PC_STATUS/frontend/login.php";
        });
}
</script>