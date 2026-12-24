<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hardware Maintenance Management System</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <link rel="icon" href="assets/images/cbe-logo.png">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #95298e;
            --primary-dark: #7d2078;
            --primary-light: rgba(149, 41, 142, 0.08);
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --border: #e5e7eb;
            --white: #ffffff;
            --shadow: 0 25px 60px rgba(15, 23, 42, 0.15);
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            background:white;
            position: relative;
            overflow: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            z-index: 0;
        }

        body::before {
            width: 260px;
            height: 260px;
            background: rgba(149, 41, 142, 0.15);
            top: -60px;
            left: -60px;
        }

        body::after {
            width: 320px;
            height: 320px;
            background: rgba(99, 102, 241, 0.10);
            bottom: -100px;
            right: -100px;
        }

        .login-box {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 560px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 28px;
            padding: 48px 42px;
            box-shadow: var(--shadow);
            animation: fadeUp 0.7s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            display: flex;
            justify-content: center;
            margin-bottom: 24px;
        }

        .logo img {
            max-width: 320px;
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .title {
            text-align: center;
            font-size: 25px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
            line-height: 1.25;
        }

        .subtitle {
            text-align: center;
            color: var(--text-light);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 34px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            height: 54px;
            padding: 0 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 15px;
            background: #fff;
            transition: all 0.25s ease;
            outline: none;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        input::placeholder {
            color: #9ca3af;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            font-size: 18px;
            cursor: pointer;
            color: #6b7280;
            user-select: none;
            transition: 0.2s ease;
        }

        .toggle-password:hover {
            color: var(--primary);
            transform: translateY(-50%) scale(1.08);
        }

        button {
            width: 100%;
            height: 54px;
            margin-top: 10px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), #b03aa8);
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 12px 24px rgba(149, 41, 142, 0.25);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(149, 41, 142, 0.35);
        }

        button:active {
            transform: scale(0.98);
        }

        .footer-text {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }

        @media (max-width: 768px) {
            .login-box {
                max-width: 100%;
                padding: 36px 24px;
                border-radius: 22px;
            }

            .title {
                font-size: 24px;
            }

            .logo img {
                max-width: 250px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-box {
                padding: 30px 20px;
            }

            .title {
                font-size: 21px;
            }

            .subtitle {
                font-size: 13px;
            }

            input,
            button {
                height: 50px;
                font-size: 14px;
            }

            .logo img {
                max-width: 220px;
            }
        }
    </style>
</head>

<body>

<div class="login-box">
    

<?php if(isset($_GET['timeout'])):
?>




<div style="

background:#fee2e2;

color:#991b1b;

padding:12px;

border-radius:10px;

text-align:center;

margin-bottom:20px;

">

Your session expired due to 30 minutes of inactivity. Please login again.

</div>




<?php endif; ?>



    <div class="logo">

        <img src="/projects/PC_STATUS/frontend/assets/images/logo.png" alt="System Logo">
    </div>

    <h1 class="title">Arada District Hardware <br>Maintenance Management System</h1>

   

    <div class="form-group">
        <label class="form-label">Username</label>
        <input id="full_name" type="text" placeholder="Enter your username">
    </div>

    <div class="form-group">
        <label class="form-label">Password</label>
        <div class="password-wrapper">
            <input id="password" type="password" placeholder="Enter your password">
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>
    </div>

  <button type="button" onclick="login()">Sign In</button>

    <!-- Footer -->
    <div class="footer-text">
        © 2026 Arada District Hardware Maintenance Management System
    </div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const icon = document.querySelector(".toggle-password");

    if (input.type === "password") {
        input.type = "text";
        icon.textContent = "🙈";
    } else {
        input.type = "password";
        icon.textContent = "👁️";
    }
}

function login() {
    fetch("/projects/PC_STATUS/backend/api/auth/login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            full_name: document.getElementById("full_name").value,
            password: document.getElementById("password").value
        })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message);
            return;
        }

        if (data.must_change_password) {
            window.location.href =
                "/projects/PC_STATUS/frontend/pages/change-password.php";
            return;
        }

        window.location.href = data.dashboard;
    })
    .catch(err => {
        console.error(err);
        alert("Something went wrong");
    });
}

window.history.pushState(null, "", window.location.href);

window.onpopstate = function () {
    window.location.href = "/projects/PC_STATUS/frontend/pages/login.php";
};


</script>
<!-- Add this script code below your existing JavaScript -->

<script>
/* Press Enter in username field */
document.getElementById("full_name").addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
        event.preventDefault();
        login();
    }
});

/* Press Enter in password field */
document.getElementById("password").addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
        event.preventDefault();
        login();
    }
});
</script>

</body>
</html>