<?php
class Booking {
    private $conn;
    private $table = "booking";

    public $id;
    public $nama;
    public $email;
    public $jenis_kamar;
    public $lama_inap;
    public $fasilitas;
    public $catatan;
    public $voucher;
    public $tanggal;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function insert() {
        $query = "INSERT INTO " . $this->table . "
                    (nama, email, jenis_kamar, lama_inap, fasilitas, catatan, voucher, tanggal)
                    VALUES(:nama, :email, :jenis_kamar, :lama_inap, :fasilitas, :catatan, :voucher, :tanggal)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":jenis_kamar", $this->jenis_kamar);
        $stmt->bindParam(":lama_inap", $this->lama_inap);
        $stmt->bindParam(":fasilitas", $this->fasilitas);
        $stmt->bindParam(":catatan", $this->catatan);
        $stmt->bindParam(":voucher", $this->voucher);
        $stmt->bindParam(":tanggal", $this->tanggal);

        return $stmt->execute();
    }
}
?>
