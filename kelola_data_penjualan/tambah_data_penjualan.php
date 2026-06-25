<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Daftar Penjualan (PHP)</title>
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
                        <li class="menu-active"><a href="#">Tampil Daftar Penjualan</a></li>
                        <li><a href="#">Tambah Data Penjualan</a></li>
                        <li><a href="#">Ubah Data Penjualan</a></li>
                        <li><a href="#">Hapus Data Penjualan</a></li>
                        <li><a href="#">Cetak Faktur</a></li>
                    </ul>
                </div>
            </aside>
            
            <main class="content">
                <div class="content-header">
                    <h2>📦 Tampil Daftar Transaksi Penjualan</h2>
                    <p>Halaman utama monitoring rekapitulasi faktur dan nota penjualan obat kepada customer.</p>
                </div>

                <div class="action-bar">
                    <button class="btn btn-add" style="background-color: #10b981;">➕ Tambah Transaksi</button>
                    <button class="btn btn-refresh" onclick="window.location.reload();">🔄 Refresh Table</button>
                    <div class="search-box">
                        <input type="text" placeholder="Cari No. Faktur...">
                    </div>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">No. Faktur</th>
                            <th width="15%">Tanggal</th>
                            <th width="20%">Nama Customer</th>
                            <th width="15%">Total Bayar</th>
                            <th width="15%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Array data ujicoba transaksi penjualan (5 baris sesuai ketentuan soal)
                        $penjualan = [
                            [
                                "no_faktur" => "0000032",
                                "tanggal" => "2026-06-25",
                                "customer" => "Firman Syah",
                                "total" => 31000,
                                "status" => "Lunas"
                            ],
                            [
                                "no_faktur" => "0000033",
                                "tanggal" => "2026-06-25",
                                "customer" => "Budi Setiawan",
                                "total" => 45000,
                                "status" => "Lunas"
                            ],
                            [
                                "no_faktur" => "0000034",
                                "tanggal" => "2026-06-25",
                                "customer" => "Siti Aminah",
                                "total" => 125000,
                                "status" => "Lunas"
                            ],
                            [
                                "no_faktur" => "0000035",
                                "tanggal" => "2026-06-25",
                                "customer" => "Andi Wijaya",
                                "total" => 18500,
                                "status" => "Pending"
                            ],
                            [
                                "no_faktur" => "0000036",
                                "tanggal" => "2026-06-25",
                                "customer" => "Dewi Lestari",
                                "total" => 62000,
                                "status" => "Lunas"
                            ]
                        ];

                        $no = 1;
                        foreach ($penjualan as $row) {
                            $status_color = ($row['status'] == 'Lunas') ? '#10b981' : '#f59e0b';
                            
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td><code>" . $row['no_faktur'] . "</code></td>";
                            echo "<td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>";
                            echo "<td><b>" . $row['customer'] . "</b></td>";
                            echo "<td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>";
                            echo "<td><span style='color: white; background-color: $status_color; padding: 2px 6px; border-radius: 4px; font-size: 0.75rem; font-weight: 600;'>" . $row['status'] . "</span></td>";
                            echo "<td>
                                    <button class='btn-sm btn-edit' style='background-color: #64748b;'>Detail</button>
                                    <button class='btn-sm btn-edit' style='background-color: #3b82f6;'>Cetak</button>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <div class="table-footer-info">
                    Menampilkan <?php echo count($penjualan); ?> rekapitulasi faktur komersial. Data nomor faktur <code>0000032</code> disesuaikan dengan lampiran nota cetak kertas ujian.
                </div>
            </main>
            
        </div>

        <footer class="footer">
            <p>&copy; 2026 - Lembar Kerja Sertifikasi Kompetensi LSP Universitas Pamulang</p>
        </footer>

    </div>

</body>
</html>