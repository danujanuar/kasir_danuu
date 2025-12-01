<?php
// proses_transaksi.php
require_once 'config/config.php';
require_once BASE_PATH . '/config/database.php';

session_start();

// Cek apakah keranjang kosong
if (empty($_SESSION['cart'])) {
    header("Location: " . BASE_URL . "kasir.php?error=cart_empty");
    exit();
}

// Cek apakah data form lengkap
if (!isset($_POST['uang_bayar'])) {
    header("Location: " . BASE_URL . "kasir.php?error=incomplete_form");
    exit();
}

 $namaPelanggan = trim($_POST['nama_pelanggan']);
 $uangBayar = (int)$_POST['uang_bayar'];
 $pelangganId = null; // Inisialisasi variabel

// --- LOGIKA UNTUK MENENTUKAN PELANGGAN ID ---
if (empty($namaPelanggan)) {
    // Jika nama pelanggan kosong, cari atau buat "Pelanggan Umum"
    $nama_default = 'Pelanggan Umum';
    $sql_check_default = "SELECT PelangganID FROM pelanggan WHERE NamaPelanggan = ? LIMIT 1";
    $stmt_check_default = $conn->prepare($sql_check_default);
    $stmt_check_default->bind_param("s", $nama_default);
    $stmt_check_default->execute();
    $result_default = $stmt_check_default->get_result();

    if ($result_default->num_rows > 0) {
        // Pelanggan "Pelanggan Umum" sudah ada, gunakan ID yang ada
        $pelanggan = $result_default->fetch_assoc();
        $pelangganId = $pelanggan['PelangganID'];
    } else {
        // Pelanggan "Pelanggan Umum" belum ada, buatkan baru secara otomatis
        $sql_insert_default = "INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?, '', '')";
        $stmt_insert_default = $conn->prepare($sql_insert_default);
        $stmt_insert_default->bind_param("s", $nama_default);
        $stmt_insert_default->execute();
        $pelangganId = $conn->insert_id; // Ambil ID baru yang baru dibuat
        $stmt_insert_default->close();
    }
    $stmt_check_default->close();

} else {
    // Jika nama pelanggan diisi, cari atau buat baru
    $sql_check = "SELECT PelangganID FROM pelanggan WHERE NamaPelanggan = ? LIMIT 1";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $namaPelanggan);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // Pelanggan sudah ada, gunakan ID yang ada
        $pelanggan = $result_check->fetch_assoc();
        $pelangganId = $pelanggan['PelangganID'];
    } else {
        // Pelanggan baru, buatkan baru
        $sql_insert = "INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?, '', '')";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("s", $namaPelanggan);
        $stmt_insert->execute();
        $pelangganId = $conn->insert_id; // Ambil ID baru
        $stmt_insert->close();
    }
    $stmt_check->close();
}

// Validasi uang bayar
 $totalHarga = 0;
foreach ($_SESSION['cart'] as $item) {
    $totalHarga += $item['Harga'] * $item['jumlah'];
}

if ($uangBayar < $totalHarga) {
    header("Location: " . BASE_URL . "kasir.php?error=insufficient_payment");
    exit();
}

// --- MULAI TRANSAKSI DATABASE ---
 $conn->begin_transaction();

try {
    // 1. Insert ke tabel penjualan dengan $pelangganID yang sudah didapat
    $sql_penjualan = "INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (NOW(), ?, ?)";
    $stmt_penjualan = $conn->prepare($sql_penjualan);
    $stmt_penjualan->bind_param("di", $totalHarga, $pelangganId);
    $stmt_penjualan->execute();
    $penjualanID = $conn->insert_id;

    // 2. Loop item di keranjang untuk insert detail dan update stok
    foreach ($_SESSION['cart'] as $produkId => $item) {
        // 2a. Insert ke detailpenjualan
        $subtotal = $item['Harga'] * $item['jumlah'];
        $sql_detail = "INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);
        $stmt_detail->bind_param("iiid", $penjualanID, $produkId, $item['jumlah'], $subtotal);
        $stmt_detail->execute();

        // 2b. Update stok di tabel produk
        $sql_stok = "UPDATE produk SET Stok = Stok - ? WHERE ProdukID = ? AND Stok >= ?";
        $stmt_stok = $conn->prepare($sql_stok);
        $stmt_stok->bind_param("iii", $item['jumlah'], $produkId, $item['jumlah']);
        $stmt_stok->execute();

        if ($stmt_stok->affected_rows === 0) {
            throw new Exception("Stok produk " . $item['NamaProduk'] . " tidak mencukupi.");
        }
    }

    // Jika semua berhasil, commit transaksi
    $conn->commit();

    // Kosongkan keranjang
    unset($_SESSION['cart']);

    // Redirect ke halaman sukses
    header("Location: " . BASE_URL . "transaksi_sukses.php?id=" . $penjualanID);
    exit();

} catch (Exception $e) {
    // Jika ada error, rollback semua perubahan
    $conn->rollback();
    die("Transaksi gagal: " . $e->getMessage());
}
?>