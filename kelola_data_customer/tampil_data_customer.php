<?php
include_once '../config/database.php';
include_once '../classes/customer.php';

$database = new Database();
$db = $database->getConnection();
$customer = new Customer($db);
$stmt = $customer->read();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Daftar Customer</h2>
    <table class="table table-bordered">
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
        </tr>
       <tbody>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr>
        <td><?php echo $row['nama_customer']; ?></td>
        <td><?php echo $row['alamat']; ?></td>
        <td><?php echo $row['no_telepon']; ?></td>
    </tr>
    <?php } ?>
</tbody>
        <?php?>
    </table>
</body>
</html>