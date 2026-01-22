<?php
class Helper {
    public static function view($path, $data = []) {
        extract($data);
        require "../app/views/$path.php";
    }
}
