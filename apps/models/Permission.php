<?php
class PermissionModel {
    public static function all() {
        return Database::connect()->query("SELECT * FROM permissions")->fetchAll();
    }
}
