<?php
session_start();
// Destruir la sesión completamente
session_destroy();
// Redirigir al login
header('Location: ./login.php');
exit;
