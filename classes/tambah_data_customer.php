<?php
include_once '../config/database.php';
include_once '../classes/customer.php';

$database = new Database();
$db = $database->getConnection();
$customer = new Customer($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pastikan nama pada input HTML adalah 'nama', 'alamat', 'telepon'
    if ($customer->create($_POST['nama'], $_POST['alamat'], $_POST['telepon'])) {
        echo "<div class='alert alert-success'>Data berhasil ditambah!</div>";
    }
}
?>
<form method="post">
    <input type="text" name="nama" placeholder="Nama" required><br>
    <input type="text" name="alamat" placeholder="Alamat" required><br>
    <input type="text" name="telepon" placeholder="Telepon" required><br>
    <button type="submit">Simpan</button>
</form>