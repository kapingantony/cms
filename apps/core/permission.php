<?php
class Permission {
    public static function has($permission) {
        $permissions = require '../app/config/permissions.php';
        $user = Auth::user();
        return in_array($permission, $permissions[$user['role']] ?? []);
    }
}
