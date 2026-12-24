<?php
session_start();

$_SESSION = [];
session_unset();
session_destroy();

header("Location: /projects/PC_STATUS/frontend/login.php");
exit;
?>