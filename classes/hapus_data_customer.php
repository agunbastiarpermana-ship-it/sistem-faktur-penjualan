<?php
include_once '../config/database.php';
include_once '../classes/customer.php';

// Inisialisasi Database dan Objek Customer
$database = new Database();
$db = $database->getConnection();
$customer = new Customer($db);

// Periksa apakah ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    // Jalankan fungsi delete dari kelas Customer
    if ($customer->delete($_GET['id'])) {
        // Jika berhasil, kembalikan ke halaman daftar customer
        header("Location: tampil_data_customer.php");
    } else {
        echo "Gagal menghapus data.";
    }
} else {
    // Jika tidak ada ID, kembali ke daftar
    header("Location: tampil_data_customer.php");
}
?>