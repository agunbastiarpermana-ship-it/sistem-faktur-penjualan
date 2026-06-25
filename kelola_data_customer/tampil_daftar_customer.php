<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Customer - Apotek</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <header class="header">
        <h1>Sistem Informasi Faktur Penjualan Apotek</h1>
    </header>

    <nav class="navigation">
    <ul>
        <li><a href="/sistem_faktur_penjualan/index.php">Beranda</a></li>
        <li><a href="/sistem_faktur_penjualan/kelola_data_perusahaan/tampil_daftar_perusahaan.php">Perusahaan</a></li>
        <li><a href="/sistem_faktur_penjualan/kelola_data_customer/tampil_data_customer.php">Data Customer</a></li>
        <li><a href="/sistem_faktur_penjualan/kelola_data_penjualan/tampil_daftar_penjualan.php">Penjualan</a></li>
    </ul>
</nav>

    <main class="content" style="padding: 20px;">
        <h2>Daftar Data Customer</h2>
        <a href="tambah_data_customer.php" style="padding: 8px 12px; background: #2563eb; color: white; text-decoration: none; border-radius: 4px;">+ Tambah Customer</a>
        
        <table border="1" style="width: 100%; margin-top: 20px; border-collapse: collapse;">
            <thead>
                <tr style="background: #f1f5f9;">
                    <th style="padding: 10px;">No</th>
                    <th>Nama Customer</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 10px; text-align: center;">1</td>
                    <td style="padding: 10px;">Budi Santoso</td>
                    <td style="padding: 10px;">Jl. Melati No. 12, Pamulang</td>
                    <td style="padding: 10px;">081234567890</td>
                    <td style="padding: 10px; text-align: center;">
                        <a href="ubah_data_customer.php">Ubah</a> | 
                        <a href="hapus_data_customer.php" style="color: red;">Hapus</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>