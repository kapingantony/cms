<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/dashboard') DashboardController::index();
if ($uri === '/ai') ContentController::aiAssist();
if ($uri === '/logs') SystemController::logs();
