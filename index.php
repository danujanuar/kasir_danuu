<?php
// index.php

// Langkah 1: Muat file konfigurasi terlebih dahulu menggunakan path relatif
// karena konstanta BASE_PATH belum ada.
require_once 'config/config.php';

// Langkah 2: Sekarang BASE_URL sudah terdefinisi, kita bisa menggunakannya.
header('Location: ' . BASE_URL . 'admin/index.php');
exit();
?>