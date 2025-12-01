<?php
// transaksi_sukses.php
require_once 'config/config.php';
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/templates/header.php';

 $penjualanId = $_GET['id'];

// Ambil detail transaksi untuk ditampilkan sebagai struk
 $sql = "SELECT p.TanggalPenjualan, p.TotalHarga, pel.NamaPelanggan
        FROM penjualan p
        JOIN pelanggan pel ON p.PelangganID = pel.PelangganID
        WHERE p.PenjualanID = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("i", $penjualanId);
 $stmt->execute();
 $transaksi = $stmt->get_result()->fetch_assoc();

 $sql_detail = "SELECT dp.JumlahProduk, dp.Subtotal, pr.NamaProduk
              FROM detailpenjualan dp
              JOIN produk pr ON dp.ProdukID = pr.ProdukID
              WHERE dp.PenjualanID = ?";
 $stmt_detail = $conn->prepare($sql_detail);
 $stmt_detail->bind_param("i", $penjualanId);
 $stmt_detail->execute();
 $detail_transaksi = $stmt_detail->get_result();

 $conn->close();
?>

<style>
/* --- Gaya Khusus Untuk Pencetakan (@media print) --- */
@media print {
    /* Sembunyikan semua elemen di halaman */
    body * {
        visibility: hidden;
    }
    /* Tampilkan hanya area struk dan isinya */
    #printable-area, #printable-area * {
        visibility: visible;
    }
    /* Posisikan area struk agar mengisi halaman */
    #printable-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    /* Gaya khusus untuk struk saat dicetak */
    .receipt {
        font-family: 'Courier New', Courier, monospace;
        font-size: 12px;
        width: 300px; /* Lebar kertas struk */
        margin: 0 auto;
        padding: 20px;
        text-align: left;
    }
    .receipt-header, .receipt-footer {
        text-align: center;
    }
    .receipt table {
        width: 100%;
        border-collapse: collapse;
    }
    .receipt table th, .receipt table td {
        border: none;
        padding: 2px 0;
    }
    .receipt .dashed-border {
        border-top: 1px dashed #000;
        margin-top: 10px;
        margin-bottom: 10px;
    }
}
</style>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white text-center">
                <h3><i class="fas fa-receipt"></i> Struk Pembelian</h3>
            </div>
            <div class="card-body">
                <!-- Area yang akan dicetak -->
                <div id="printable-area">
                    <div class="receipt">
                        <div class="receipt-header">
                            <h4>UMKM KEREN</h4>
                            <p>Jl. Contoh No. 123, Jakarta<br>Telp: 0812-3456-7890</p>
                            <div class="dashed-border"></div>
                        </div>
                        
                        <p><strong>No. Transaksi:</strong> #<?php echo str_pad($penjualanId, 6, '0', STR_PAD_LEFT); ?></p>
                        <p><strong>Tanggal:</strong> <?php echo date('d/m/Y H:i:s', strtotime($transaksi['TanggalPenjualan'])); ?></p>
                        <p><strong>Kasir:</strong> Admin</p>
                        <p><strong>Pelanggan:</strong> <?php echo htmlspecialchars($transaksi['NamaPelanggan']); ?></p>
                        
                        <div class="dashed-border"></div>
                        
                        <table>
                            <thead>
                                <tr>
                                    <th colspan="3">DAFTAR BELANJA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while($item = $detail_transaksi->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?>. <?php echo htmlspecialchars($item['NamaProduk']); ?></td>
                                    <td><?php echo $item['JumlahProduk']; ?> x Rp <?php echo number_format($item['Subtotal'] / $item['JumlahProduk'], 0, ',', '.'); ?></td>
                                    <td style="text-align: right;">Rp <?php echo number_format($item['Subtotal'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        
                        <div class="dashed-border"></div>
                        
                        <table>
                            <tr>
                                <td colspan="2"><strong>Total Pembelian:</strong></td>
                                <td style="text-align: right;"><strong>Rp <?php echo number_format($transaksi['TotalHarga'], 0, ',', '.'); ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Tunai:</strong></td>
                                <td style="text-align: right;">Rp <?php echo number_format($transaksi['TotalHarga'], 0, ',', '.'); ?></td> <!-- Asumsi tunai = total -->
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Kembalian:</strong></td>
                                <td style="text-align: right;">Rp 0</td> <!-- Asumsi kembalian 0 -->
                            </tr>
                        </table>

                        <div class="dashed-border"></div>

                        <div class="receipt-footer">
                            <p>*** TERIMA KASIH ***<br>Barang yang sudah dibeli<br>tidak dapat dikembalikan</p>
                        </div>
                    </div>
                </div>
                <!-- Akhir area yang akan dicetak -->

                <hr>
                <div class="d-grid gap-2">
                    <button onclick="printReceipt()" class="btn btn-info"><i class="fas fa-print"></i> Cetak Struk</button>
                    <a href="<?php echo BASE_URL; ?>kasir.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Transaksi Baru</a>
                    <a href="<?php echo BASE_URL; ?>admin/penjualan/laporan.php" class="btn btn-secondary"><i class="fas fa-list"></i> Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printReceipt() {
    window.print();
}
</script>

<?php require_once BASE_PATH . '/templates/footer.php'; ?>