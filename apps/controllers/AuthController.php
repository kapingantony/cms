<?php
class AuthController {
    public static function login() {
        $user = User::find($_POST['email']);
        if ($user && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: /dashboard");
        }
    }
}
