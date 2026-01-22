<?php
class PersegiPanjang {
    // Property
    public $panjang;
    public $lebar;

    // Constructor
    public function __construct($panjang, $lebar) {
        $this->panjang = $panjang;
        $this->lebar = $lebar;
    }

    // Method
    public function hitungLuas() {
        return $this->panjang * $this->lebar;
    }
}

// Buat objek dan tampilkan hasil luasnya
$persegi = new PersegiPanjang(10, 5);
echo "Luas Persegi Panjang: " . $persegi->hitungLuas() . "<br>";
?>
