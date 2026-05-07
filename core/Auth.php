<?php
namespace Core;

class Auth
{
    public static function isLoggedIn()
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    public static function getUser()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function getRole()
    {
        return $_SESSION['role'] ?? null;
    }

    public static function redirectIfNotLoggedIn()
    {
        if (!self::isLoggedIn()) {
            header('Location: ' . URLROOT . '/?url=auth/login');
            exit;
        }
    }
}
