<?php
class Auth {
    public static function user() {
        return $_SESSION['user'] ?? null;
    }
    public static function check() {
        return self::user() !== null;
    }
}
