<?php
// Mulai session
session_start();

// Jika admin belum login, redirect ke halaman login
if (!isset($_SESSION['admin'])) {
    header('Location: login.php'); // pastikan login.php ada di folder yang sama
    exit;
}

// Jika sudah login, redirect ke dashboard
header('Location: dashboard.php');
exit;
