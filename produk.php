<?php
require_once "Database.php";

class Produk {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        return $this->db->conn->query("SELECT * FROM produk");
    }

    public function insert($nama, $harga, $stok) {
        $sql = "INSERT INTO produk (nama, harga, stok) VALUES ('$nama_produk', '$harga', '$stok')";
        return $this->db->conn->query($sql);
    }

    public function getById($id) {
        return $this->db->conn->query("SELECT * FROM produk WHERE id='$id'");
    }

    public function update($id, $nama, $harga, $stok) {
        $sql = "UPDATE produk SET nama='$nama', harga='$harga', stok='$stok' WHERE id='$id'";
        return $this->db->conn->query($sql);
    }

    public function delete($id) {
        return $this->db->conn->query("DELETE FROM produk WHERE id='$id'");
    }
}
?>
