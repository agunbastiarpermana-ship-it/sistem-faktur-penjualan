<?php
include_once '../config/database.php';
include_once '../classes/customer.php';

$database = new Database();
$db = $database->getConnection();
$customer = new Customer($db);
$stmt = $customer->read();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
    <h2>Daftar Customer</h2>
  <table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['nama_customer']); ?></td>
            <td><?php echo htmlspecialchars($row['alamat']); ?></td>
            <td><?php echo htmlspecialchars($row['no_telepon']); ?></td>
            <td>
                <a href="ubah_data_customer.php?id=<?php echo $row['id_customer']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus_data_customer.php?id=<?php echo $row['id_customer']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
    </table>
    <a href="tambah_data_customer.php" class="btn btn-primary">Tambah Lagi</a>
</div>