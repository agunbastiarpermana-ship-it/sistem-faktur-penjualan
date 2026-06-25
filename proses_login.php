<?php
session_start();
include 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$username = $_POST['username'];
$password = $_POST['password'];

// Query untuk mencari user berdasarkan username
$query = "SELECT * FROM user WHERE username = :username";
$stmt = $db->prepare($query);
$stmt->bindParam(":username", $username);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// Cek apakah user ditemukan dan password cocok
if ($data && password_verify($password, $data['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    header("Location: index.php"); // Arahkan ke halaman utama setelah sukses
} else {
    echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
}
?>