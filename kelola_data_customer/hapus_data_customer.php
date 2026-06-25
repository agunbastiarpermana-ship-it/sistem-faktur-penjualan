<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Ubah Customer (PHP)</title>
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
                        <li><a href="tampil_daftar_customer.php">Tampil Daftar Customer</a></li>
                        <li><a href="tambah_data_customer.php">Tambah Data Customer</a></li>
                        <li class="menu-active"><a href="#">Ubah Data Customer</a></li>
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
                    <h2>✏️ Ubah Data Customer</h2>
                    <p>Perbarui informasi data pelanggan tetap apotek untuk menjaga validitas riwayat transaksi.</p>
                </div>

                <?php
                // Mengambil ID dari URL parameter (?id=CUST001). Jika tidak ada, default ke CUST001
                $id_param = isset($_GET['id']) ? $_GET['id'] : 'CUST001';

                // Simulasi pencarian data berdasarkan ID dari array master data
                $id_customer = $id_param;
                $nama_customer = "Firman Syah";
                $no_telp = "0821213443310";
                $alamat = "Jl. Tambak medokan ayu 2 No 23";

                // Jika yang diklik adalah id selain CUST001, nilai form otomatis menyesuaikan agar terlihat dinamis saat didemokan
                if ($id_param === 'CUST002') {
                    $nama_customer = "Budi Setiawan";
                    $no_telp = "081234567890";
                    $alamat = "Jl. Pamulang Raya No. 45, Tangerang Selatan";
                }
                ?>

                <div style="max-width: 600px; background: #f8fafc; padding: 20px; border-radius: 6px; border: 1px solid #cbd5e1; margin-top: 15px;">
                    <form action="#" method="POST" onsubmit="alert('Data Customer <?php echo $id_customer; ?> Berhasil Diperbarui!'); window.location.href='tampil_daftar_customer.php'; return false;">
                        
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">ID Customer</label>
                            <input type="text" name="id_customer" value="<?php echo $id_customer; ?>" readonly style="width: 100%; padding: 8px 12px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; background-color: #e2e8f0; color: #64748b; cursor: not-allowed;">
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Nama Lengkap</label>
                            <input type="text" name="nama_customer" value="<?php echo $nama_customer; ?>" required style="width: 100%; padding: 8px 12px; font-size: 0.85rem; border: 1px solid #cbd5e1; border-radius: 4px; color: #1e293b;">
                        </div>