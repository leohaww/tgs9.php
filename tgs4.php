<?php
class User {
    // Property
    private $username;

    // Method
    public function setUsername($username) {
        $this->username = $username;
    }

    public function getUsername() {
        return $this->username;
    }
}

// Ubah nilai username dan tampilkan hasilnya
$user = new User();
$user->setUsername("admin");
echo "Username: " . $user->getUsername() . "<br>";
$user->setUsername("user123");
echo "Username setelah diubah: " . $user->getUsername() . "<br>";
?>
