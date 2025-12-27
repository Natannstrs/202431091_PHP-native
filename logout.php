<?php
require_once 'includes/session.php';
require_once 'includes/function.php';

// Hapus semua session
$_SESSION = array();

// Hapus cookie session jika ada
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// Hancurkan session
session_destroy();

// Redirect ke login dengan pesan
session_start();
setFlashMessage('success', 'Anda telah berhasil logout');
header('Location: login.php');
exit();
?>