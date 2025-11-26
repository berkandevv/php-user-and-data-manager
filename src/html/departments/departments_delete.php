<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../includes/header.php';

use models\Department;

try {
    $department = new Department(department_id: (int)$_GET['id']);
    $department->destroy();
    header('Location: departments_list.php?message=Department+deleted+successfully');
    exit;
} catch (Exception $e) {
    header('Location: departments_list.php?error=' . urlencode($e->getMessage()));
    exit;
}
