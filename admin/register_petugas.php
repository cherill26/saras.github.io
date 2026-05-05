<?php
require_once('../config/koneksi.php');

if (isset($_POST["tambah_petugas"])) {
    $nama_petugas = $_POST['nama_petugas'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $telp = $_POST['telp'];
    $level = $_POST['level'];


    mysqli_query($conn, "INSERT INTO tbl_petugas VALUES (
            '',
            '$nama_petugas',
            '$username',
            '$password',
            '$telp',
            '$level'
        )");

    if (mysqli_affected_rows($conn) > 0) {
        echo "
            <script>
                alert('Petugas berhasil ditambahkan');
                window.location.href='index.php?page=data_petugas';
            </script>
            ";
    } else {
        echo "
            <script>
                alert('Petugas gagal ditambahkan');
            </script>
            ";
    }
}
?>