<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../includes/header.php';

use models\Employee;

try {
    $employee = new Employee(employee_id: (int)$_GET['id']);
    $employee->destroy();
    header('Location: employees_list.php?message=Employee+deleted+successfully');
    exit;
} catch (Exception $e) {
    header('Location: employees_list.php?error=' . urlencode($e->getMessage()));
    exit;
}
