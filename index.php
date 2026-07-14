<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/ArticleController.php';

$controller = new ArticleController($pdo);
$controller->index();
