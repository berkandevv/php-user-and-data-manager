<?php
// Iniciar la sesión solo si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirigir al login si el usuario no está autenticado
if (!isset($_SESSION['user_logged_in']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header('Location: ../../login.php');
    exit;
}

// Variables globales del usuario actual
$currentUser = $_SESSION['user_data'] ?? null;
$isGuest = (bool)($currentUser['is_guest'] ?? false);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $pageTitle ?? 'Human Resource Management'; ?></title>
    <link rel="stylesheet" href="/src/css/styles.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
</head>

<body>
    <div class="header-container">
        <div class="container">
            <div class="row align-items-center">

                <!-- Título -->
                <div class="col-md-6">
                    <h1 class="header-title">
                        <i class="fa fa-users"></i>
                        <?php echo $pageTitle ?? 'Human Resource Management'; ?>
                    </h1>
                </div>

                <!-- Información del usuario conectado -->
                <?php if ($currentUser): ?>
                    <div class="col-md-6">
                        <div class="user-info-card d-flex align-items-center">

                            <div class="user-avatar">
                                <?= strtoupper(substr($currentUser['name'], 0, 1)) ?>
                            </div>

                            <div class="user-details">
                                <div class="user-name">
                                    <?= htmlspecialchars($currentUser['name']) ?>
                                    <?php if ($isGuest): ?>
                                        <span class="badge guest-badge">Guest</span>
                                    <?php else: ?>
                                        <span class="badge manager-badge">Manager</span>
                                    <?php endif; ?>
                                </div>

                                <div class="user-role">
                                    <?= $isGuest ? 'Read-only mode' : 'Full access' ?>
                                </div>

                                <div class="login-time">
                                    <i class="fa fa-clock-o"></i>
                                    Logged in since: <?= date('H:i', strtotime($currentUser['login_time'])) ?>
                                </div>
                            </div>

                            <a href="../../../logout.php" class="logout-btn">
                                <i class="fa fa-sign-out"></i> Log out
                            </a>

                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
