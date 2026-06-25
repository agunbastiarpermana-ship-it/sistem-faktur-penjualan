<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Faktur Penjualan - Kelola Data Perusahaan</title>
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
                        <li class="menu-active"><a href="#">Tampil Daftar Perusahaan</a></li>
                        <li><a href="#">Tambah Data Perusahaan</a></li>
                        <li><a href="#">Ubah Data Perusahaan</a></li>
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
                    <h2>📋 Tampil Daftar Perusahaan Supplier / Mitra</h2>
                    <p>Halaman manajemen master data untuk melihat, menambah, mengubah, dan menghapus profil mitra penyuplai obat.</p>
                </div>

                <div class="action-bar">
                    <button class="btn btn-add">➕ Tambah Data Perusahaan</button>
                    <button class="btn btn-refresh" onclick="window.location.reload();">🔄 Refresh Tabel</button>
                    <div class="search-box">
                        <input type="text" placeholder="Cari nama perusahaan...">
                    </div>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Perusahaan</th>
                            <th width="20%">No. Telepon / Fax</th>
                            <th width="35%">Alamat Perusahaan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><b>PT. Kimia Farma Trading</b></td>
                            <td>(021) 384-7709</td>
                            <td>Jl. Budi Utomo No. 1, Jakarta Pusat</td>
                            <td>
                                <button class="btn-sm btn-edit">Ubah</button>
                                <button class="btn-sm btn-delete">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><b>PT. Kalbe Farma Tbk</b></td>
                            <td>(021) 893-5353</td>
                            <td>Kawasan Industri Delta Silicon, Cikarang</td>
                            <td>
                                <button class="btn-sm btn-edit">Ubah</button>
                                <button class="btn-sm btn-delete">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td><b>PT. Sanbe Farma</b></td>
                            <td>(022) 601-5696</td>
                            <td>Jl. Tamansari No. 10, Bandung</td>
                            <td>
                                <button class="btn-sm btn-edit">Ubah</button>
                                <button class="btn-sm btn-delete">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td><b>PT. Dexa Medica</b></td>
                            <td>(021) 745-2525</td>
                            <td>Titan Center, Bintaro Jaya Sektor 7, Tangerang</td>
                            <td>
                                <button class="btn-sm btn-edit">Ubah</button>
                                <button class="btn-sm btn-delete">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td><b>PT. Pharos Indonesia</b></td>
                            <td>(021) 720-0981</td>
                            <td>Jl. Limo No. 40, Permata Hijau, Jakarta Selatan</td>
                            <td>
                                <button class="btn-sm btn-edit">Ubah</button>
                                <button class="btn-sm btn-delete">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="table-footer-info">
                    Menampilkan 5 data ujicoba master data perusahaan.
                </div>
            </main>
            
        </div>

        <footer class="footer">
            <p>&copy; 2026 - Lembar Kerja Sertifikasi Kompetensi LSP Universitas Pamulang</p>
        </footer>

    </div>

</body>
</html>