<?php require __DIR__ . '/config.php'; unset($_SESSION['admin_id'],$_SESSION['admin_name']);session_regenerate_id(true);header('Location: admin_login.php');exit;
