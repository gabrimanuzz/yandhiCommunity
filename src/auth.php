<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    function isLoggedIn(): bool {
        return isset($_SESSION['user-id']) && isset($_SESSION['username']);
    }

    function requireLogin(): void {
        if (!isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    function currentUsername(): ?string {
        return $_SESSION['username'] ?? null;
    }

    function currentUserId(): ?int {
        return isset($_SESSION['user-id']) ? (int) $_SESSION['user-id'] : null;
    }
