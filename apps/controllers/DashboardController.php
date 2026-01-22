<?php
class DashboardController {
    public static function index() {
        Middleware::permission('dashboard.view');
        Helper::view('user/dashboard');
    }
}
