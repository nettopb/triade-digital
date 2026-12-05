<?php
declare(strict_types=1);
require __DIR__.'/../app/Controllers/DemoController.php';
$controller = new DemoController();
$page = $_GET['page'] ?? 'login';
$controller->show(is_string($page) ? $page : '');
