<?php



if (session_status() === PHP_SESSION_NONE) {

    session_start();

}





// ================================

// Auto Logout After 30 Minutes

// ================================



$timeout = 30 * 60; // 30 minutes





if (isset($_SESSION['LAST_ACTIVITY'])) {



    $inactive_time = time() - $_SESSION['LAST_ACTIVITY'];



    if ($inactive_time > $timeout) {



        session_unset();

        session_destroy();



        header("Location: /projects/PC_STATUS/frontend/login.php?timeout=1");

        exit();

    }

}





// Update activity time

$_SESSION['LAST_ACTIVITY'] = time();



?>