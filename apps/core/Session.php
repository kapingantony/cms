<?php
class Session {
    public static function start() {
        if (!session_id()) session_start();
    }
}
