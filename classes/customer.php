<?php
class Customer {
    private $conn;
    private $table_name = "master_customer";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nama, $alamat, $telepon) {
        $query = "INSERT INTO " . $this->table_name . " (nama_customer, alamat, no_telepon) VALUES (:nama, :alamat, :telepon)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":alamat", $alamat);
        $stmt->bindParam(":telepon", $telepon);
        return $stmt->execute();
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>