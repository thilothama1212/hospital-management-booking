<?php require __DIR__ . '/config.php'; header('Location: ' . (logged_in() ? 'dashboard.php' : 'login.php')); exit;
