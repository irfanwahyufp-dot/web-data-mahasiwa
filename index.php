<?php
session_start();
// Proteksi halaman: Jika belum masuk/login, tendang ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa 2026</title>
    <link rel="stylesheet" href="assets/Style.css">
</head>
<body>

    <!-- Navigasi -->
    <h1>Data Mahasiswa 2026</h1>
    <nav>
        <a href="index.php">Home</a> | 
        <a href="Profile.php">Profil</a> | 
        <a href="contact.php">Contact</a> | 
        <a href="inputdata.php" class="active">Data Mahasiswa</a> |
        <a href="logout.php" style="color: red; font-weight: bold; margin-left: 20px;">Logout</a>
    </nav>
    <hr>

    <!-- Form Input -->
    <h2>Input Nilai Mahasiswa</h2>
    <form action="#" method="post" enctype="multipart/form-data">
        <fieldset>
            <table>
                <tr>
                    <td><label for="nama">Masukan Nama :</label></td>
                    <td><input type="text" id="nama" name="nama" required></td>
                </tr>
                <tr>
                    <td><label for="uts">UTS :</label></td>
                    <td><input type="number" id="uts" name="uts" required></td>
                </tr>
                <tr>
                    <td><label for="uas">UAS :</label></td>
                    <td><input type="number" id="uas" name="uas" required></td>
                </tr>
                <tr>
                    <td><label for="tugas">Tugas :</label></td>
                    <td><input type="number" id="tugas" name="tugas" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td><button type="submit" name="submit">Simpan Data</button></td>
                </tr>
            </table>
        </fieldset>
    </form>

</body>
</html>