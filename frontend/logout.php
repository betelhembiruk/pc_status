

<?php




session_start();




// Remove all session variables

$_SESSION = [];







// Delete session cookie

if (ini_get("session.use_cookies")) {




    $params = session_get_cookie_params();




    setcookie(

        session_name(),

        '',

        time() - 42000,

        $params["path"],

        $params["domain"],

        $params["secure"],

        $params["httponly"]

    );

}







// Destroy session

session_destroy();







// Redirect

if (isset($_GET['timeout']))
{




    header("Location: /projects/PC_STATUS/frontend/login.php?timeout=1");




} else {




    header("Location: /projects/PC_STATUS/frontend/login.php");




}




exit();




?>

