<?php
class SystemController {
    public static function logs() {
        Middleware::permission('system.logs');
        Helper::view('admin/logs');
    }
}
