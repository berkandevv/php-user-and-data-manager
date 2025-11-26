<?php
require_once __DIR__ . '/vendor/autoload.php';

$pageTitle = "HR & OE Management";

require_once __DIR__ . '/src/includes/header.php';
require_once __DIR__ . '/src/includes/navbar.php';
?>

<div id="section">
    <h3>Human Resource and Order Entries Management</h3>

    <div class="alert alert-info mt-3">
        <h5>👋 Welcome, <?= $currentUser['name'] ?></h5>
        <p class="mb-0">
            <?php if ($isGuest): ?>
                <strong>Guest Mode:</strong> You can only view the information.
            <?php else: ?>
                <strong>Manager Mode:</strong> You have full access to the system.
            <?php endif; ?>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/src/includes/footer.php'; ?>
