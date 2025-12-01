<?php
// proses_login.php
require_once 'config/config.php';
require_once BASE_PATH . '/config/database.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cari admin berdasarkan username
    $stmt = $conn->prepare("SELECT * FROM admin WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        // Verifikasi password
        if (password_verify($password, $admin['Password'])) {
            // Password benar, buat session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['Username'];
            $_SESSION['admin_nama'] = $admin['NamaLengkap'];

            // Arahkan ke dashboard
            header('Location: ' . BASE_URL . 'admin/index.php');
            exit();
        }
    }

    // Jika username atau password salah
    header('Location: ' . BASE_URL . 'login.php?error=1');
    exit();
}
?>