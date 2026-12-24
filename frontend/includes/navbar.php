<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;

if (!$user) {
    header("Location: /projects/PC_STATUS/frontend/pages/login.php");
    exit;
}
?>

<style>
.navbar {
    height: 60px;
    background: #95298e;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 20px;
    position: fixed;
    top: 0;
    left: 250px;
    right: 0;
    z-index: 1000;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.nav-left {
    font-weight: bold;
    font-size: 16px;
}

.nav-right {
    display: flex;
    gap: 15px;
    align-items: center;
}

.nav-btn {
    background: white;
    color: #95298e;
    border: none;
    padding: 6px 10px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.nav-btn:hover {
    opacity: 0.9;
}
</style>

<div class="navbar">
    <div class="nav-left">
        Logged in as: <?= htmlspecialchars($user["full_name"]) ?> (<?= $user["role"] ?>)
    </div>

    <div class="nav-right">
        <button class="nav-btn" onclick="openResetModal()">Reset Password</button>
        <button class="nav-btn" onclick="logout()">Logout</button>
    </div>
</div>

<script>
function logout() {
    fetch("/projects/PC_STATUS/backend/api/auth/logout.php")
        .then(() => {
            window.location.href = "/projects/PC_STATUS/frontend/pages/login.php";
        });
}

function openResetModal() {
    const html = `
        <div id="resetBox" style="
            position:fixed; inset:0; background:rgba(0,0,0,0.5);
            display:flex; justify-content:center; align-items:center; z-index:99999;
        ">
            <div style="background:white; padding:20px; width:350px; border-radius:10px;">
                <h3>Reset Password</h3>

                <input type="password" id="newPass"
                    placeholder="New Password"
                    style="width:100%; padding:10px; margin:10px 0;">

                <button onclick="submitReset()"
                    style="width:100%; background:#95298e; color:white; padding:10px;">
                    Update
                </button>

                <button onclick="document.getElementById('resetBox').remove()"
                    style="width:100%; margin-top:10px; background:#999; color:white; padding:10px;">
                    Cancel
                </button>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML("beforeend", html);
}

function submitReset() {
    const password = document.getElementById("newPass").value;

    fetch("/projects/PC_STATUS/backend/api/auth/reset-password.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({ password })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.success) {
            document.getElementById("resetBox").remove();
        }
    });
}
</script>