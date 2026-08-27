<?php
ini_set('session.save_path', __DIR__ . '/sessions');
session_start();
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Chuyển hướng về login (không cần .php nhờ .htaccess)
header("Location: login");
exit();
?>