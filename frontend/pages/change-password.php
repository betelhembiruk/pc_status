<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: /projects/PC_STATUS/frontend/pages/login.php");
    exit;
}

$user = $_SESSION["user"];
$user_id = $user["id"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f4f4f7, #e9e9f3);
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 380px;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            color: #95298e;
            margin-bottom: 10px;
        }

        .hint {
            font-size: 12px;
            color: #6b7280;
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #95298e;
            box-shadow: 0 0 5px rgba(149,41,142,0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #95298e;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        button:hover {
            background: #7d2078;
        }

        #msg {
            text-align: center;
            margin-top: 12px;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h2>Change Password</h2>

        <p class="hint">
            Must include: 1 Capital letter, 1 Number, min 6 characters
        </p>

        <input id="current_password" type="password" placeholder="Current Password">
        <input id="new_password" type="password" placeholder="New Password">
        <input id="confirm_password" type="password" placeholder="Confirm Password">

        <button onclick="changePassword()">
            Update Password
        </button>

        <p id="msg"></p>

    </div>

</div>

<script>
function changePassword() {

    const msg = document.getElementById("msg");

    const current_password = document.getElementById("current_password").value.trim();
    const new_password = document.getElementById("new_password").value.trim();
    const confirm_password = document.getElementById("confirm_password").value.trim();

    if (!current_password || !new_password || !confirm_password) {
        msg.style.color = "red";
        msg.innerText = "All fields are required";
        return;
    }

    fetch("/projects/PC_STATUS/backend/api/auth/change-password.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({
            user_id: <?= $user_id ?>,
            current_password,
            new_password,
            confirm_password
        })
    })
    .then(res => res.json())
    .then(data => {

        if (!data.success) {
            msg.style.color = "red";
            msg.innerText = data.message;
            return;
        }

        msg.style.color = "green";
        msg.innerText = "Password updated successfully! Redirecting...";

        setTimeout(() => {
            window.location.href = "/projects/PC_STATUS/frontend/login.php";
        }, 1500);
    })
    .catch(err => {
        console.log(err);
        msg.style.color = "red";
        msg.innerText = "Server error";
    });
}
</script>

</body>
</html>