<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Hapus Transaksi (PHP)</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="container">
        
        <header class="header">
            <h1>Sistem Informasi Faktur Penjualan Apotek</h1>
            <p>Sertifikasi Profesi - Universitas Pamulang</p>
        </header>

        <nav class="navigation">
            <ul>
                <li><a href="../index.php">Beranda (Menu Utama)</a></li>
                <li><a href="#">Kelola Data Perusahaan</a></li>
                <li><a href="#">Kelola Data Customer</a></li>
                <li><a href="#" class="active">Kelola Data Penjualan</a></li>
            </ul>
        <nav class="navigation">
    <ul>
        <li><a href="/sistem_faktur_penjualan/index.php">Beranda</a></li>
        <li><a href="/sistem_faktur_penjualan/kelola_data_perusahaan/tampil_daftar_perusahaan.php">Perusahaan</a></li>
        <li><a href="/sistem_faktur_penjualan/kelola_data_customer/tampil_data_customer.php">Data Customer</a></li>
        <li><a href="/sistem_faktur_penjualan/kelola_data_penjualan/tampil_daftar_penjualan.php">Penjualan</a></li>
    </ul>
</nav>

        <div class="main-layout">
            
            <aside class="sidebar">
                <div class="sidebar-title">STRUKTUR MENU</div>
                
                <div class="menu-group">
                    <span class="folder-title">📁 Kelola Data Perusahaan</span>
                    <ul>
                        <li><a href="../kelola_data_perusahaan/tampil_daftar_perusahaan.php">Tampil Daftar Perusahaan</a></li>
                        <li><a href="#">Tambah Data Perusahaan</a></li>
                        <li><a href="#">Ubah Data Perusahaan</a></li>
                        <li><a href="#">Hapus Data Perusahaan</a></li>
                    </ul>
                </div>

                <div class="menu-group">
                    <span class="folder-title">📁 Kelola Data Customer</span>
                    <ul>
                        <li><a href="../kelola_data_customer/tampil_daftar_customer.php">Tampil Daftar Customer</a></li>
                        <li><a href="../kelola_data_customer/tambah_data_customer.php">Tambah Data Customer</a></li>
                        <li><a href="../kelola_data_customer/ubah_data_customer.php">Ubah Data Customer</a></li>
                        <li><a href="../kelola_data_customer/hapus_data_customer.php">Hapus Data Customer</a></li>
                        <li><a href="../kelola_data_customer/cetak_data_customer.php">Preview / Cetak Data Customer</a></li>
                    </ul>
                </div>

                <div class="menu-group">
                    <span class="folder-title">📁 Kelola Data Penjualan</span>
                    <ul>
                        <li><a href="tampil_daftar_penjualan.php">Tampil Daftar Penjualan</a></li>
                        <li><a href="tambah_data_penjualan.php">Tambah Data Penjualan</a></li>
                        <li><a href="ubah_data_penjualan.php">Ubah Data Penjualan</a></li>
                        <li class="menu-active"><a href="#">Hapus Data Penjualan</a></li>
                        <li><a href="#">Cetak Faktur</a></li>
                    </ul>
                </div>
            </aside>
            
            <main class="content">
                <div class="content-header">
                    <h2>⚠️ Konfirmasi Hapus Transaksi Penjualan</h2>
                    <p>Harap berhati-hati. Menghapus transaksi penjualan akan membatalkan riwayat faktur yang telah diterbitkan.</p>
                </div>

                <?php
                // Menangkap parameter No Faktur dari URL. Default ke '0000032' jika kosong
                $faktur_param = isset($_GET['no_faktur']) ? $_GET['no_faktur'] : '0000032';

                $no_faktur = $faktur_param;
                $tanggal = "2026-06-25";
                $customer = "Firman Syah";
                $total_bayar = 31000;

                // Simulasi data kondisional dinamis untuk demo pengujian
                if ($faktur_param === '0000033') {
                    $customer = "Budi Setiawan";
                    $total_bayar = 45000;
                }
                ?>

                <div style="max-width: 600px; background: #fff5f5; padding: 25px; border-radius: 6px; border: 1px solid #feb2b2; margin-top: 15px;">
                    <h3 style="color: #9b2c2c; font-size: 1.05rem; margin-bottom: 10px;">
                        🛑 Apakah Anda yakin ingin menghapus faktur penjualan ini?
                    </h3>
                    <p style="font-size: 0.85rem; color: #742a2a; margin-bottom: 20px; line-height: 1.4;">
                        Tindakan ini bersifat permanen. Menghapus data faktur berpotensi memengaruhi rekapitulasi laporan keuangan dan stok obat apotek.
                    </p>

                    <table style="width: 100%; font-size: 0.85rem; border-collapse: collapse; margin-bottom: 20px; background: #ffffff; border-radius: 4px; border: 1px solid #e2e8f0;">
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px; font-weight: 600; color: #4a5568; width: 35%;">No. Faktur</td>
                            <td style="padding: 10px; color: #1a202c; font-family: monospace; font-weight: bold;"><?php echo $no_faktur; ?></td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px; font-weight: 600; color: #4a5568;">Tanggal Transaksi</td>
                            <td style="padding: 10px; color: #1a202c;"><?php echo date('d/m/Y', strtotime($tanggal)); ?></td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px; font-weight: 600; color: #4a5568;">Nama Customer</td>
                            <td style="padding: 10px; color: #1a202c;"><b><?php echo $customer; ?></b></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; font-weight: 600; color: #4a5568;">Total Pembayaran</td>
                            <td style="padding: 10px; color: #ef4444; font-weight: bold;">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></td>
                        </tr>
                    </table>

                    <form action="#" method="POST" onsubmit="alert('Faktur Penjualan <?php echo $no_faktur; ?> Berhasil Dihapus!'); window.location.href='tampil_daftar_penjualan.php'; return false;">
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn" style="background-color: #ef4444; color: white; border: none; padding: 8px 16px; font-size: 0.8rem; font-weight: 600; border-radius: 4px; cursor: pointer;">🔥 Ya, Hapus Transaksi</button>
                            <button type="button" class="btn" onclick="window.location.href='tampil_daftar_penjualan.php';" style="background-color: #64748b; color: white; border: none; padding: 8px 16px; font-size: 0.8rem; font-weight: 600; border-radius: 4px; cursor: pointer;">🚫 Batal</button>
                        </div>
                    </form>
                </div>
            </main>
            
        </div>

        <footer class="footer">
            <p>&copy; 2026 - Lembar Kerja Sertifikasi Kompetensi LSP Universitas Pamulang</p>
        </footer>

    </div>

</body>
</html>