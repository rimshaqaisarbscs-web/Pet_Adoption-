<?php
session_start();

// 1. Saari session variables ko khali kar dein
$_SESSION = array();

// 2. Agar session cookie exist karti hai toh usay expire kar dein
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Session ko puri tarah destroy kar dein
session_destroy();

// 4. User ko login page par redirect kar dein
header("Location: login.php");
exit();
?>