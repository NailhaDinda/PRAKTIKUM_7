<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Dengan Fungsi</title>
</head>
<body>
<h2>Kalkulator Sederhana dengan Fungsi</h2>

<form method="POST" action="">
    Bilangan 1: <input type="number" name="bil1" required><br><br>
    Bilangan 2: <input type="number" name="bil2" required><br><br>
    <input type="submit" name="tambah" value="Tambah (+)">
    <input type="submit" name="kurang" value="Kurang (-)">
    <input type="submit" name="kali" value="Kali (×)">
    <input type="submit" name="bagi" value="Bagi (/)">
</form>

<?php
// Fungsi-fungsi operasi matematika
function tambah($a, $b) {
    return $a + $b;
}

function kurang($a, $b) {
    return $a - $b;
}

function kali($a, $b) {
    return $a * $b;
}

function bagi($a, $b) {
    if ($b != 0)
        return $a / $b;
    else
        return "Tidak dapat dibagi oleh 0";
}

// Logika perhitungan
if (isset($_POST['bil1']) && isset($_POST['bil2'])) {
    $bil1 = $_POST['bil1'];
    $bil2 = $_POST['bil2'];

    if (isset($_POST['tambah'])) {
        $hasil = tambah($bil1, $bil2);
        $op = "Penjumlahan";
    } elseif (isset($_POST['kurang'])) {
        $hasil = kurang($bil1, $bil2);
        $op = "Pengurangan";
    } elseif (isset($_POST['kali'])) {
        $hasil = kali($bil1, $bil2);
        $op = "Perkalian";
    } elseif (isset($_POST['bagi'])) {
        $hasil = bagi($bil1, $bil2);
        $op = "Pembagian";
    }

    echo "<br><h3>Hasil $op: $hasil</h3>";
}
?>
</body>
</html>
