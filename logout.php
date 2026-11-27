<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION = []; //zera o array SESSION
if (ini_get("session.use_cookies")) { 
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, // invalida o cookie de sessão
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy(); // destrói a sessão do servidor
header('Location: login.php');
exit;
