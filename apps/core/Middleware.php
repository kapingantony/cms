<?php
class Middleware {
    public static function permission($perm) {
        if (!Auth::check() || !Permission::has($perm)) {
            die("403 Forbidden");
        }
    }
}
