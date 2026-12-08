<?php require 'includes/init.php';
unset($_SESSION['cust']);session_regenerate_id(true);flash('Anda sudah keluar.');header('Location: index.php');
