<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Beranda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<h1>Selamat Datang di Sistem Faktur, <?php echo $_SESSION['username']; ?></h1>
<nav>
    <a href="kelola_data_customer/tampil_data_customer.php">Kelola Customer</a> | 
    <a href="logout.php">Logout</a>
</nav>
    <div class="container">
        
        <header class="header">
            <h1>Sistem Informasi Faktur Penjualan Apotek</h1>
            <p>Sertifikasi Profesi - Universitas Pamulang</p>
        </header>

        <nav class="navigation">
    <ul>
        <li><a href="index.php" class="active">Beranda</a></li>
        <li><a href="kelola_data_perusahaan/tampil_data_perusahaan.php">Kelola Data Perusahaan</a></li>
        <li><a href="kelola_data_customer/tampil_data_customer.php">Kelola Data Customer</a></li>
        <li><a href="kelola_data_penjualan/tampil_data_penjualan.php">Kelola Data Penjualan</a></li>
    </ul>
</nav>

        <li><a href="index.php">Beranda</a></li>
        <li><a href="kelola_data_perusahaan/tampil_data_perusahaan.php">Perusahaan</a></li>
        <li><a href="kelola_data_customer/tampil_data_customer.php">Data Customer</a></li>
        <li><a href="kelola_data_penjualan/tampil_daftar_penjualan.php">Penjualan</a></li>
        <11><a href="kelola_data_penjualan/cetak_faktur.php">Cetak Faktur</a>
                </p>

                <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                    <a href="kelola_data_perusahaan/tampil_daftar_perusahaan.php" style="padding: 20px; background: #e2e8f0; border-radius: 8px; text-decoration: none; color: #334155; width: 200px; font-weight: bold;">🏢 Data Perusahaan</a>
                    <a href="kelola_data_customer/tampil_daftar_customer.php" style="padding: 20px; background: #e2e8f0; border-radius: 8px; text-decoration: none; color: #334155; width: 200px; font-weight: bold;">👥 Data Customer</a>
                    <a href="kelola_data_penjualan/tampil_daftar_penjualan.php" style="padding: 20px; background: #3b82f6; border-radius: 8px; text-decoration: none; color: white; width: 200px; font-weight: bold;">🛒 Transaksi Penjualan</a>
                </div>
            </main>
        </div>

        <footer class="footer">
            <p>&copy; 2026 - Lembar Kerja Sertifikasi Kompetensi LSP Universitas Pamulang</p>
        </footer>

    </div>

</body>
</html>