<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Ubah Transaksi (PHP)</title>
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
                        <li class="menu-active"><a href="#">Ubah Data Penjualan</a></li>
                        <li><a href="#">Hapus Data Penjualan</a></li>
                        <li><a href="#">Cetak Faktur</a></li>
                    </ul>
                </div>
            </aside>
            
            <main class="content">
                <div class="content-header">
                    <h2>✏️ Ubah Data Transaksi Penjualan</h2>
                    <p>Perbarui rincian item, kuantitas, atau data pelengkap faktur penjualan obat.</p>
                </div>

                <?php
                // Simulasi memuat data transaksi lama berdasarkan nomor faktur 0000032
                $no_faktur_lama = "0000032";
                $tanggal_lama = "2026-06-25";
                $customer_terpilih = "CUST001"; // ID Firman Syah
                ?>

                <div style="background: #f8fafc; padding: 20px; border-radius: 6px; border: 1px solid #cbd5e1; margin-top: 15px;">
                    <form action="#" method="POST" onsubmit="alert('Perubahan Faktur Penjualan Berhasil Diperbarui!'); window.location.href='tampil_daftar_penjualan.php'; return false;">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                            <div>
                                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">No. Faktur (Kunci)</label>
                                <input type="text" name="no_faktur" value="<?php echo $no_faktur_lama; ?>" readonly style="width: 100%; padding: 8px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; background-color: #e2e8f0; color: #64748b; font-family: monospace; cursor: not-allowed;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Tanggal Transaksi</label>
                                <input type="date" name="tanggal" value="<?php echo $tanggal_lama; ?>" required style="width: 100%; padding: 8px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; color: #1e293b;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Nama Customer</label>
                                <select name="id_customer" required style="width: 100%; padding: 8px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; color: #1e293b; background-color: #fff;">
                                    <option value="CUST001" <?php if($customer_terpilih == 'CUST001') echo 'selected'; ?>>Firman Syah (CUST001)</option>
                                    <option value="CUST002" <?php if($customer_terpilih == 'CUST002') echo 'selected'; ?>>Budi Setiawan (CUST002)</option>
                                    <option value="CUST003" <?php if($customer_terpilih == 'CUST003') echo 'selected'; ?>>Siti Aminah (CUST003)</option>
                                    <option value="CUST004" <?php if($customer_terpilih == 'CUST004') echo 'selected'; ?>>Andi Wijaya (CUST004)</option>
                                    <option value="CUST005" <?php if($customer_terpilih == 'CUST005') echo 'selected'; ?>>Dewi Lestari (CUST005)</option>
                                </select>
                            </div>
                        </div>

                        <hr style="border: 0; border-top: 1px solid #cbd5e1; margin-bottom: 20px;">

                        <h3 style="font-size: 0.95rem; color: #1e293b; margin-bottom: 10px;">📋 Edit Item Kuantitas Obat</h3>
                        
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; margin-bottom: 20px; background-color: #ffffff; border: 1px solid #cbd5e1;">
                            <thead>
                                <tr style="background-color: #f1f5f9; border-bottom: 1px solid #cbd5e1;">
                                    <th style="padding: 10px; text-align: left; width: 45%;">Nama Obat / Produk</th>
                                    <th style="padding: 10px; text-align: right; width: 20%;">Harga Satuan</th>
                                    <th style="padding: 10px; text-align: center; width: 15%;">Jumlah (Qty)</th>
                                    <th style="padding: 10px; text-align: right; width: 20%;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="padding: 10px;">
                                        <input type="text" value="Amoxicillin 500mg" readonly style="width:100%; border:none; background:transparent; font-weight:600;">
                                    </td>
                                    <td style="padding: 10px; text-align: right;">Rp 18.000</td>
                                    <td style="padding: 10px; text-align: center;">
                                        <input type="number" name="qty_item1" value="1" min="0" style="width: 60px; text-align: center; padding: 4px; border: 1px solid #cbd5e1; border-radius: 4px;">
                                    </td>
                                    <td style="padding: 10px; text-align: right; font-weight: 600;">Rp 18.000</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="padding: 10px;">
                                        <input type="text" value="Paracetamol 500mg" readonly style="width:100%; border:none; background:transparent; font-weight:600;">
                                    </td>
                                    <td style="padding: 10px; text-align: right;">Rp 13.000</td>
                                    <td style="padding: 10px; text-align: center;">
                                        <input type="number" name="qty_item2" value="1" min="0" style="width: 60px; text-align: center; padding: 4px; border: 1px solid #cbd5e1; border-radius: 4px;">
                                    </td>
                                    <td style="padding: 10px; text-align: right; font-weight: 600;">Rp 13.000</td>
                                </tr>
                                <tr style="background-color: #f8fafc; font-weight: bold; border-top: 2px solid #cbd5e1;">
                                    <td colspan="3" style="padding: 12px; text-align: right; font-size: 0.9rem;">Total Bayar Baru :</td>
                                    <td style="padding: 12px; text-align: right; color: #2563eb; font-size: 1rem;">Rp 31.000</td>
                                </tr>
                            </tbody>
                        </table>

                        <div style="display: flex; gap: 10px; justify-content: flex-end;">
                            <button type="button" class="btn" onclick="window.location.href='tampil_daftar_penjualan.php';" style="background-color: #64748b; color: white; border: none; padding: 8px 16px; font-weight: 600; border-radius: 4px; cursor: pointer;">🚫 Batal</button>
                            <button type="submit" class="btn" style="background-color: #3b82f6; color: white; border: none; padding: 8px 20px; font-weight: 600; border-radius: 4px; cursor: pointer;">💾 Perbarui Faktur</button>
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