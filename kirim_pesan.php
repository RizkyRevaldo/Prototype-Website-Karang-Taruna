<?php
// 1. Pengaturan koneksi
$host = "localhost";
$user = "root";
$pass = "aldo2305#";
$db = "db_karangtaruna";

// 2 membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// 3. Cek koneksi
if (!$conn) {
    die("koneksi gagal: ". mysqli_connect_error());
}

//4. Logika pengiriman pesan
if (isset($_POST['submit'])) {
    //mengambil data dari form hmtl
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);  
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    //perintah SQL untuk memasukkan data
    $query = "INSERT INTO pesan_kontak (nama, kontak, pesan) VALUES ('$nama', '$kontak', '$pesan')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pesan Berhasil Dikirim!');
        window.location.href='index.html#Kontak';</script>";

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>