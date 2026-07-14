<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/AdminController.php';

$controller = new AdminController($pdo);
$controller->ajouter();
