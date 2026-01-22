<?php
class Role {
    public static function all() {
        return Database::connect()->query("SELECT * FROM roles")->fetchAll();
    }
}
