<?php
// kasir.php
require_once __DIR__ . '/config/auth.php'; // GUNAKAN INI
require_once __DIR__ . '/config/config.php';
require_once BASE_PATH . '/templates/header.php';
// ... sisanya tetap sama

// Ambil data produk dan pelanggan
 $produk_result = $conn->query("SELECT ProdukID, NamaProduk, Harga, Stok FROM produk ORDER BY NamaProduk ASC");
 $pelanggan_result = $conn->query("SELECT PelangganID, NamaPelanggan FROM pelanggan ORDER BY NamaPelanggan ASC");

 $conn->close();
?>

<div class="row">
    <!-- Daftar Produk -->
    <div class="col-md-8">
        <h3><i class="fas fa-box"></i> Pilih Produk</h3>
        <div class="row">
            <?php if ($produk_result->num_rows > 0): ?>
                <?php while($produk = $produk_result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card product-card h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title"><?php echo htmlspecialchars($produk['NamaProduk']); ?></h5>
                                <p class="card-text">
                                    Rp <?php echo number_format($produk['Harga'], 0, ',', '.'); ?><br>
                                    <small class="text-muted">Stok: <span class="fw-bold <?php if ($produk['Stok'] <= 5) echo 'text-danger'; ?>"><?php echo $produk['Stok']; ?></span></small>
                                </p>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary" onclick="addToCart(<?php echo $produk['ProdukID']; ?>)">
                                        <i class="fas fa-cart-plus"></i> Tambah
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="openStockModal(<?php echo $produk['ProdukID']; ?>, '<?php echo htmlspecialchars($produk['NamaProduk']); ?>', <?php echo $produk['Stok']; ?>)">
                                        <i class="fas fa-plus-circle"></i> Tambah Stok
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Tidak ada produk dengan stok tersedia.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Keranjang Belanja -->
    <div class="col-md-4">
        <h3><i class="fas fa-shopping-basket"></i> Keranjang</h3>
        <form action="<?php echo BASE_URL; ?>proses_transaksi.php" method="POST">
            <div class="card">
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cart-body">
                            <!-- Isi keranjang akan dimuat oleh JavaScript -->
                        </tbody>
                    </table>
                    <hr>
                    <h5>Total: <span id="total-belanja" class="float-end">Rp 0</span></h5>
                    <hr>
                    
                    <div class="mb-3">
                        <label for="nama_pelanggan" class="form-label">Nama Pelanggan (Opsional)</label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" placeholder="Kosongkan untuk pelanggan umum">
                    </div>

                    <div class="mb-3">
                        <label for="uang-bayar" class="form-label">Uang Bayar</label>
                        <input type="number" name="uang_bayar" id="uang-bayar" class="form-control" placeholder="Masukkan uang bayar" oninput="calculateChange()" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <h5 id="kembalian" class="text-success">Rp 0</h5>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="fas fa-credit-card"></i> Bayar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL UNTUK TAMBAH STOK -->
<div class="modal fade" id="stockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Stok Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addStockForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalProdukNama" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="modalProdukNama" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="modalStokSekarang" class="form-label">Stok Sekarang</label>
                        <input type="number" class="form-control" id="modalStokSekarang" readonly>
                    </div>
                    <input type="hidden" id="modalProdukId" name="produk_id">
                    <div class="mb-3">
                        <label for="modalJumlah" class="form-label">Jumlah Ditambahkan</label>
                        <input type="number" class="form-control" name="jumlah" id="modalJumlah" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/templates/footer.php'; ?>