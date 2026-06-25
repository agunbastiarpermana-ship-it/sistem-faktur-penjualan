<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Ubah Data Perusahaan</title>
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
                        <li class="menu-active"><a href="#">Ubah Data Perusahaan</a></li>
                        <li><a href="#">Hapus Data Perusahaan</a></li>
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
                    <h2>✏️ Ubah Data Perusahaan Supplier</h2>
                    <p>Silakan perbarui informasi profil perusahaan penyuplai obat di bawah ini dengan benar.</p>
                </div>

                <div style="max-width: 600px; background: #f8fafc; padding: 20px; border-radius: 6px; border: 1px solid #cbd5e1; margin-top: 15px;">
                    <form action="#" method="POST" onsubmit="alert('Data berhasil diperbarui!'); return false;">
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">ID Perusahaan (Otomatis)</label>
                            <input type="text" value="PRSH001" readonly style="width: 100%; padding: 8px 12px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; background-color: #e2e8f0; color: #64748b; cursor: not-allowed;">
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Nama Perusahaan</label>
                            <input type="text" value="PT. Kimia Farma Trading" required style="width: 100%; padding: 8px 12px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; color: #1e293b;">
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">No. Telepon / Fax</label>
                            <input type="text" value="(021) 384-7709" required style="width: 100%; padding: 8px 12px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; color: #1e293b;">
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Alamat Perusahaan</label>
                            <textarea required style="width: 100%; padding: 8px 12px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; color: #1e293b; min-height: 80px; resize: vertical;">Jl. Budi Utomo No. 1, Jakarta Pusat</textarea>
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-add" style="background-color: #3b82f6;">💾 Simpan Perubahan</button>
                            <button type="button" class="btn btn-refresh" onclick="history.back();" style="background-color: #64748b;">🚫 Batal</button>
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