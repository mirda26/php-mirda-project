<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = [];

    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $hp    = trim($_POST['hp'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($nama === '') {
        $errors[] = "Nama tidak boleh kosong";
    }

    if ($email === '') {
        $errors[] = "Email tidak boleh kosong";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }

    if ($hp === '') {
        $errors[] = "Nomor HP tidak boleh kosong";
    } elseif (!preg_match('/^(\+62|62|0)[0-9]{8,13}$/', $hp)) {
        $errors[] = "Nomor HP harus angka dan valid";
    }

    if ($pesan === '') {
        $errors[] = "Pesan tidak boleh kosong";
    }

    if (!empty($errors)) {
        echo "<h3>Terjadi Kesalahan:</h3><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<a href='index.php'>Kembali</a>";
        exit;
    }

    $nama  = htmlspecialchars($nama);
    $email = htmlspecialchars($email);
    $hp    = htmlspecialchars($hp);
    $pesan = htmlspecialchars($pesan);

    echo "<h2>Terima Kasih $nama</h2>";
    echo "<p>Email: $email</p>";
    echo "<p>No HP: $hp</p>";
    echo "<p>Pesan Kamu: $pesan</p>";

} else {
    echo "Metode Request tidak valid";
}
?>
