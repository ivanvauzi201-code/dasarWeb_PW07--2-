<?php
// Praktikum 1 - langkah 2 (contoh dasar isset)
$nama = "John";
if (isset($nama)) {
    echo "Variabel 'nama' telah didefinisikan.";
} else {
    echo "Variabel 'nama' tidak ditemukan atau bernilai null.";
}
echo "<br>";

// Langkah 3 (soal 1.1)
$umur;
if (isset($umur) && $umur >= 18) {
    echo "Anda sudah dewasa.";
} else {
    echo "Anda belum dewasa atau variabel 'umur' tidak ditemukan.";
}
echo "<br>";

// Langkah 5 (soal 1.2)
$data = array("nama" => "Jane", "usia" => 25);
if (isset($data["nama"])) {
    echo "Nama: " . $data["nama"];
} else {
    echo "Variabel 'nama' tidak ditemukan dalam array.";
}
