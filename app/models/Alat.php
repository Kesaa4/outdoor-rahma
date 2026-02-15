<?php
class Alat {
    private $conn;
    private $table = "alat";

    public $id;
    public $nama_alat;
    public $kategori_id;
    public $stok;
    public $harga_per_hari;
    public $deskripsi;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($kategori_id = null, $search = null) {
        $query = "SELECT a.*, k.nama_kategori 
                  FROM " . $this->table . " a 
                  LEFT JOIN kategori k ON a.kategori_id = k.id 
                  WHERE 1=1";
        
        if($kategori_id) {
            $query .= " AND a.kategori_id = :kategori_id";
        }
        if($search) {
            $query .= " AND a.nama_alat LIKE :search";
        }
        
        $query .= " ORDER BY a.nama_alat ASC";
        
        $stmt = $this->conn->prepare($query);
        
        if($kategori_id) {
            $stmt->bindParam(":kategori_id", $kategori_id);
        }
        if($search) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(":search", $searchTerm);
        }
        
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT a.*, k.nama_kategori 
                  FROM " . $this->table . " a 
                  LEFT JOIN kategori k ON a.kategori_id = k.id 
                  WHERE a.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStok($id, $jumlah, $operasi = 'kurang') {
        if($operasi == 'kurang') {
            $query = "UPDATE " . $this->table . " SET stok = stok - :jumlah WHERE id = :id";
        } else {
            $query = "UPDATE " . $this->table . " SET stok = stok + :jumlah WHERE id = :id";
        }
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":jumlah", $jumlah);
        return $stmt->execute();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (nama_alat, kategori_id, stok, harga_per_hari, deskripsi) 
                  VALUES (:nama_alat, :kategori_id, :stok, :harga_per_hari, :deskripsi)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama_alat", $data['nama_alat']);
        $stmt->bindParam(":kategori_id", $data['kategori_id']);
        $stmt->bindParam(":stok", $data['stok']);
        $stmt->bindParam(":harga_per_hari", $data['harga_per_hari']);
        $stmt->bindParam(":deskripsi", $data['deskripsi']);
        
        return $stmt->execute();
    }

    public function update($data) {
        $query = "UPDATE " . $this->table . " 
                  SET nama_alat = :nama_alat, 
                      kategori_id = :kategori_id, 
                      stok = :stok, 
                      harga_per_hari = :harga_per_hari, 
                      deskripsi = :deskripsi 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $data['id']);
        $stmt->bindParam(":nama_alat", $data['nama_alat']);
        $stmt->bindParam(":kategori_id", $data['kategori_id']);
        $stmt->bindParam(":stok", $data['stok']);
        $stmt->bindParam(":harga_per_hari", $data['harga_per_hari']);
        $stmt->bindParam(":deskripsi", $data['deskripsi']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
