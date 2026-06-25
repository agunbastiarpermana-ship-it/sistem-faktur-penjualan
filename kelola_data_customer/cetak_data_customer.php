<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Data Customer</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        
        /* CSS ini hanya berlaku saat diprint */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <h2>Laporan Data Customer</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Customer</th>
                <th>Alamat</th>
                <th>No. Telepon</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Budi Santoso</td>
                <td>Jl. Melati No. 12, Pamulang</td>
                <td>081234567890</td>
            </tr>
        </tbody>
    </table>

    <br>
    <button class="no-print" onclick="window.print()">Cetak Halaman Ini</button>
    <a href="tampil_data_customer.php" class="no-print">Kembali</a>

</body>
</html>