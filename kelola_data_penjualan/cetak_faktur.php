<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Faktur Penjualan</title>
    <style>
        body { font-family: 'Arial', sans-serif; padding: 20px; }
        .faktur-header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background: #eee; }
        .no-print { margin-top: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="faktur-header">
        <h1>FAKTUR PENJUALAN</h1>
        <p>Apotek Sehat Mandiri</p>
    </div>

    <p><strong>Tanggal:</strong> 25/06/2026</p>
    
    <table>
        <tr>
            <th>Deskripsi Barang</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Total</th>
        </tr>
        <tr>
            <td>Obat Batuk Syrup</td>
            <td>2</td>
            <td>Rp 15.000</td>
            <td>Rp 30.000</td>
        </tr>
    </table>

    <div class="no-print">
        <button onclick="window.print()">Print Faktur Sekarang</button>
        <a href="tampil_daftar_penjualan.php">Kembali</a>
    </div>

</body>
</html>