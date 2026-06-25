<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Hapus Data Perusahaan</title>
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
                        <li><a href="data_perusahaan.html">Tampil Daftar Perusahaan</a></li>
                        <li><a href="#">Tambah Data Perusahaan</a></li>
                        <li><a href="#">Ubah Data Perusahaan</a></li>
                        <li class="menu-active"><a href="#">Hapus Data Perusahaan</a></li>
                    </ul>
                </div>

                <div class="menu-group">
                    <span class="folder-title">📁 Kelola Data Customer</span>
                    <ul>
                        <li><a href="#">Tampil Daftar Customer</a></li>
                        <li><a href="#">Tambah Data Customer</a></li>
                        <li><a href="#">Ubah Data Customer</a></li>
                        <li><a href="#">Hapus Data Customer</a></li>
                        <li><a href="#">Preview / Cetak Data Customer</a></li>
                    </ul>
                </div>

                <div class="menu-group">
                    <span class="folder-title">📁 Kelola Data Penjualan</span>
                    <ul>
                        <li><a href="#">Tampil Daftar Penjualan</a></li>
                        <li><a href="#">Tambah Data Penjualan</a></li>
                        <li><a href="#">Ubah Data Penjualan</a></li>
                        <li><a href="#">Hapus Data Penjualan</a></li>
                        <li><a href="#">Cetak Faktur</a></li>
                    </ul>
                </div>
            </aside>
            
            <main class="content">
                <div class="content-header">
                    <h2>⚠️ Konfirmasi Hapus Data Perusahaan</h2>
                    <p>Halaman proteksi tindakan hapus untuk memastikan data tidak hilang secara tidak sengaja.</p>
                </div>

                <div style="max-width: 600px; background: #fff5f5; padding: 25px; border-radius: 6px; border: 1px solid #feb2b2; margin-top: 15px;">
                    <h3 style="color: #9b2c2c; font-size: 1.05rem; margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                        🛑 Apakah Anda yakin ingin menghapus data ini?
                    </h3>
                    <p style="font-size: 0.85rem; color: #742a2a; margin-bottom: 20px; line-height: 1.4;">
                        Data perusahaan yang telah dihapus dapat mengganggu riwayat transaksi atau manifes distribusi obat yang terkait dengan supplier ini.
                    </p>

                    <table style="width: 100%; font-size: 0.85rem; border-collapse: collapse; margin-bottom: 20px; background: #ffffff; border-radius: 4px; border: 1px solid #e2e8f0;">
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px; font-weight: 600; color: #4a5568; width: 35%;">ID Perusahaan</td>
                            <td style="padding: 10px; color: #1a202c;">PRSH001</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px; font-weight: 600; color: #4a5568;">Nama Perusahaan</td>
                            <td style="padding: 10px; color: #1a202c;"><b>PT. Kimia Farma Trading</b></td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px; font-weight: 600; color: #4a5568;">No. Telepon</td>
                            <td style="padding: 10px; color: #1a202c;">(021) 384-7709</td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; font-weight: 600; color: #4a5568;">Alamat</td>
                            <td style="padding: 10px; color: #1a202c; line-height: 1.4;">Jl. Budi Utomo No. 1, Jakarta Pusat</td>
                        </tr>
                    </table>

                    <form action="#" method="POST" onsubmit="alert('Data Perusahaan Berhasil Dihapus!'); history.back(); return false;">
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn" style="background-color: #ef4444; color: white; padding: 8px 16px;">🔥 Ya, Hapus Permanen</button>
                            <button type="button" class="btn" onclick="history.back();" style="background-color: #64748b; color: white; padding: 8px 16px;">🚫 Batal</button>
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