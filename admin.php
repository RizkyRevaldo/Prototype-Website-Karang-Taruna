<?php
// Tampilkan error 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root"; 
$pass = "aldo2305#"; 
$db   = "db_karangtaruna";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$query  = "SELECT * FROM pesan_kontak ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Pesan Masuk</title>
    <style>
        body { font-family: Arial; background: #1a1a1a; color: white; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #222; }
        th, td { border: 1px solid #444; padding: 12px; text-align: left; }
        th { background: #ff0000; }
    </style>
</head>
<body>
    <h1>Daftar Pesan Warga RW 05</h1>
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Kontak</th>
            <th>Pesan</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?php echo $row['tanggal']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['kontak']; ?></td>
            <td><?php echo $row['pesan']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>