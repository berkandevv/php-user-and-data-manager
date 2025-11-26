<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../includes/header.php';

use models\Job;

try {
    $id = trim((string)$_GET['id']);   // normalizamos
    $job = new Job(job_id: $id);
    $job->destroy();
    header('Location: jobs_list.php?message=Job+deleted+successfully');
    exit;
} catch (Exception $e) {
    header('Location: jobs_list.php?error=' . urlencode($e->getMessage()));
    exit;
}
