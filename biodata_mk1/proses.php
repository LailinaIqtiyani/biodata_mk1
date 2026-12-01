<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Membaca data daripada borang dan menyimpan ke dalam session
    $_SESSION['nama'] = $_POST['nama'];
    $_SESSION['matrik'] = $_POST['matrik'];
    $_SESSION['program'] = $_POST['program'];
    $_SESSION['telefon'] = $_POST['telefon'];

    // Terus ke halaman papar.php
    header("Location: papar.php");
    exit();
}
?>