<?php
session_start();

// Session'u temizle
session_destroy();

// Çerezleri sil
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Ana sayfaya yönlendir
header('Location: ../index.php');
exit;
?>