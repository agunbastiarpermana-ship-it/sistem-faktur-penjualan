<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Daftar Customer (PHP)</title>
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
        ><a href="/sistem_faktur_penjualan/kelola_data_penjualan/tampil_daftar_penjualan.php">Penjualan</a></li>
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
                        <li class="menu-active"><a href="#">Tampil Daftar Customer</a></li>
                        <li><a href="tambah_data_customer.php">Tambah Data Customer</a></li>
                        <li><a href="ubah_data_customer.php">Ubah Data Customer</a></li>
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
                    <h2>👥 Tampil Daftar Customer Apotek</h2>
                    <p>Halaman manajemen untuk mengelola data pelanggan tetap dan pasien yang terdaftar di sistem.</p>
                </div>

                <div class="action-bar">
                    <a href="tambah_data_customer.php" class="btn btn-add" style="background-color: #10b981; text-decoration: none; display: inline-block; color: white;">➕ Tambah Customer</a>
                    <button class="btn btn-refresh" onclick="window.location.reload();">🔄 Refresh Table</button>
                    <div class="search-box">
                        <input type="text" placeholder="Cari nama pelanggan...">
                    </div>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">ID Customer</th>
                            <th width="25%">Nama Lengkap</th>
                            <th width="15%">No. Telepon</th>
                            <th width="25%">Alamat Rumah</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Simulasi data dummy dari database SQL
                        $customers = [
                            [
                                "id" => "CUST001",
                                "nama" => "Firman Syah",
                                "telp" => "0821213443310",
                                "alamat" => "Jl. Tambak medokan ayu 2 No 23"
                            ],
                            [
                                "id" => "CUST002",
                                "nama" => "Budi Setiawan",
                                "telp" => "081234567890",
                                "alamat" => "Jl. Pamulang Raya No. 45, Tangerang Selatan"
                            ],
                            [
                                "id" => "CUST003",
                                "nama" => "Siti Aminah",
                                "telp" => "085711223344",
                                "alamat" => "Jl. Puspitek No. 12, Buaran Serpong"
                            ],
                            [
                                "id" => "CUST004",
                                "nama" => "Andi Wijaya",
                                "telp" => "081988776655",
                                "alamat" => "Jl. Raya Viktor No. 8, BSD City"
                            ],
                            [
                                "id" => "CUST005",
                                "nama" => "Dewi Lestari",
                                "telp" => "082299887766",
                                "alamat" => "Jl. Ciater Barat No. 102, Ciputat"
                            ]
                        ];

                        $no = 1;
                        foreach ($customers as $row) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td><b>" . $row['nama'] . "</b></td>";
                            echo "<td>" . $row['telp'] . "</td>";
                            echo "<td>" . $row['alamat'] . "</td>";
                            echo "<td>
                                    <a href='ubah_data_customer.php?id=" . $row['id'] . "' class='btn-sm btn-edit' style='text-decoration: none; display: inline-block;'>Ubah</a>
                                    <button class='btn-sm btn-delete' onclick=\"alert('Hapus data " . $row['id'] . "?');\">Hapus</button>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <div class="table-footer-info">
                    Menampilkan <?php echo count($customers); ?> data master customer aktif terdaftar. Data baris pertama diselaraskan dengan lampiran nota transaksi lembar ujian.
                </div>
            </main>
            
        </div>

        <footer class="footer">
            <p>&copy; 2026 - Lembar Kerja Sertifikasi Kompetensi LSP Universitas Pamulang</p>
        </footer>

    </div>

</body>
</html>