<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    function isLoggedIn(): bool {
        return isset($_SESSION['user-id']) && isset($_SESSION['username']);
    }

    function requireLogin(): bool {
        if (!isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    function currentUsername(): ?string {
        return $_SESSION['username'] ?? null;
    }