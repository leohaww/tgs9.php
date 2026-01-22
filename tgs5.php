<?php
class Mobil {
    // Property
    public $merk;

    // Constructor
    public function __construct($merk) {
        $this->merk = $merk;
    }

    // Method
    public function infoMobil() {
        echo "Merk Mobil: " . $this->merk . "<br>";
    }
}

// Buat 2 objek Mobil dengan merk berbeda dan tampilkan masing-masing informasinya
$mobil1 = new Mobil("Toyota");
$mobil1->infoMobil();

$mobil2 = new Mobil("Honda");
$mobil2->infoMobil();
?>
