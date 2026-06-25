<?php
include_once '../config/database.php';
include_once '../classes/customer.php';

$database = new Database();
$db = $database->getConnection();
$customer = new Customer($db);

$id = $_GET['id'];
// Query untuk mengambil data lama berdasarkan ID
$query = "SELECT * FROM master_customer WHERE id_customer = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(":id", $id);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_POST) {
    if ($customer->update($id, $_POST['nama'], $_POST['alamat'], $_POST['telepon'])) {
        header("Location: tampil_data_customer.php");
    }
}
?>
<form method="post">
    <input type="text" name="nama" value="<?php echo $row['nama_customer']; ?>" required>
    <input type="text" name="alamat" value="<?php echo $row['alamat']; ?>" required>
    <input type="text" name="telepon" value="<?php echo $row['no_telp']; ?>" required>
    <button type="submit">Update Data</button>
</form>