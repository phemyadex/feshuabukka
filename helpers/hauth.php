<?php
    function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    function isLoggedIn() {
        startSession();
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    function requireLogin() {
        if (!isLoggedIn()) {
            redirect('index.php?page=login');
        }
    }

    function requireGuest() {
        if (isLoggedIn()) {
            redirect('index.php?page=dashboard');
        }
    }

    function logoutUser() {
        startSession();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        redirect('index.php?page=login');
    }

    function asset($path) {
        return BASE_URL . '/' . ltrim($path, '/');
    }

?>