<?php
require_once('../config/koneksi.php');

if (isset($_POST["tambah_petugas"])) {
    $nama_petugas = $_POST['nama_petugas'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

   

    mysqli_query($conn, "INSERT INTO tbl_petugas VALUES (
            '',
            '$nama_pengadu',
            '$username',
            '$password',
            '$level'
            
        )");
         
    if (mysqli_affected_rows($conn) > 0) {
        echo "
            <script>
                alert('petugas berhasil ditambahkan');
                window.location.href='index.php?page=petugas';
            </script>
            ";
    } else {
        echo "
            <script>
                alert('petugas gagal ditambahkan');
                 window.location.href='index.php?page=petugas';
            </script>
            ";
    }
}
?>