<?php
// logout.php
session_start();

// Hancurkan semua session
session_unset();
session_destroy();

// Arahkan kembali ke halaman login
header('Location: ' . BASE_URL . 'login.php?logout=1');
exit();
?>