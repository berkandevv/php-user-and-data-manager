<?php
session_start();

// Configurar zona horaria al inicio
date_default_timezone_set('Europe/Madrid');

// Acceso como invitado
if (isset($_POST['guest_login'])) {
    session_regenerate_id(true); // Evita fijación de sesión
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_data'] = [
        'username' => 'guest',
        'name' => 'Guest',
        'login_time' => date('Y-m-d H:i:s'),
        'is_guest' => true
    ];
    header('Location: index.php');
    exit;
}

// Acceso como manager
if (isset($_POST['manager_login'])) {
    $password = $_POST['password'] ?? '';
    if ($password === '12345678') {
        session_regenerate_id(true); // Evita fijación de sesión
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_data'] = [
            'username' => 'manager',
            'name' => 'Manager',
            'login_time' => date('Y-m-d H:i:s'),
            'is_guest' => false
        ];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Incorrect password';
    }
}

// Si ya está logueado, redirigir a la página principal
if (isset($_SESSION['user_logged_in'])) {
    header('Location: index.php');
    exit;
}

$pageTitle = "Login - HR/OE Management";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="/src/css/styles.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        /* Contenedor principal del login */
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 15px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.20);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: #ecf0f1;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-header-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .login-header-title {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 500;
        }

        .login-subtitle {
            font-size: 0.9rem;
            margin: 2px 0 0;
            opacity: 0.8;
        }

        .login-body {
            padding: 22px 22px 18px;
        }

        .login-body p {
            margin-bottom: 12px;
            color: #7f8c8d;
        }

        .btn-access {
            padding: 12px;
            font-size: 15px;
            margin: 8px 0;
            border-radius: 25px;
            display: block;
        }

        .btn-access small {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .or-divider {
            text-align: center;
            margin: 12px 0;
            font-size: 0.85rem;
            color: #95a5a6;
            position: relative;
        }

        .or-divider::before,
        .or-divider::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: #dfe6e9;
        }

        .or-divider::before {
            left: 0;
        }

        .or-divider::after {
            right: 0;
        }

        .login-footer {
            padding: 0 22px 18px;
            font-size: 0.8rem;
            color: #95a5a6;
            text-align: center;
        }

        .login-footer a {
            color: #ecf0f1;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <!-- Cabecera login -->
            <div class="login-header">
                <div class="login-header-icon">
                    <i class="fa fa-users"></i>
                </div>
                <div>
                    <h1 class="login-header-title">HR/OE Management</h1>
                    <p class="login-subtitle">Sign in to continue</p>
                </div>
            </div>

            <!-- Cuerpo login -->
            <div class="login-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger py-2">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <p class="text-muted">Select your access type:</p>

                <!-- Botón Invitado -->
                <form method="POST" action="">
                    <button type="submit" name="guest_login" class="btn btn-success btn-access w-100">
                        👤 Access as Guest<br>
                        <small>Read-only mode</small>
                    </button>
                </form>

                <div class="or-divider">or</div>

                <!-- Botón Manager -->
                <button type="button" class="btn btn-primary btn-access w-100" data-toggle="modal" data-target="#managerModal">
                    👨‍💼 Access as Manager<br>
                    <small>Full access</small>
                </button>
            </div>

            <div class="login-footer">
                &copy; <?= date('Y') ?> HR &amp; OE Management System
            </div>
        </div>
    </div>

    <!-- Manager -->
    <div class="modal fade" id="managerModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Manager Login</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Password:</label>
                            <input type="password" class="form-control" name="password" required
                                placeholder="Enter 12345678">
                            <small class="form-text text-muted">
                                Default password: <code>12345678</code>
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="manager_login" class="btn btn-primary">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
