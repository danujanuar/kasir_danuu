<?php
// login.php
require_once 'config/config.php';
require_once BASE_PATH . '/templates/header.php';
?>

<style>
    body {
        background-color: #007bff;
        background: linear-gradient(to right, #0052cc, #007bff);
    }
    .login-container {
        max-width: 400px;
        margin: 100px auto;
        padding: 40px;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }
    .login-container h1 {
        text-align: center;
        margin-bottom: 30px;
    }
</style>

<div class="container">
    <div class="login-container">
        <h1><i class="fas fa-user-shield"></i> Login Admin</h1>
        
        <?php
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-danger">Username atau password salah!</div>';
        }
        if (isset($_GET['logout'])) {
            echo '<div class="alert alert-success">Anda telah berhasil logout.</div>';
        }
        ?>

        <form action="proses_login.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" name="username" id="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

<?php require_once BASE_PATH . '/templates/footer.php'; ?>