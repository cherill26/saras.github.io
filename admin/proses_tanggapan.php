<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['kirim_tanggapan'])) {
    $id_pengaduan = $_POST['id_pengaduan'];
    $id_petugas = $_SESSION['id_petugas'];
    $tgl_tanggapan = date('Y-m-d');
    $tanggapan = $_POST['tanggapan'];

    $query = mysqli_query($conn, "INSERT INTO tbl_tanggapan VALUES (
            '',
            '$id_pengaduan',
            '$tgl_tanggapan',
            '$tanggapan',
            '$id_petugas'
        )");

    if ($tanggapan != NULL) {
        $update = mysqli_query($conn, "UPDATE tbl_pengaduan SET status = 'selesai' WHERE id_pengaduan = '$id_pengaduan'");
    }

    if (mysqli_affected_rows($conn) > 0) {
        echo "
            <script>
                alert('Pengaduan berhasil ditanggapi');
                window.location.href='index.php?page=tanggapan';
            </script>
            ";
    } else {
        echo "
            <script>
                alert('Pengaduan gagal ditanggapi');
                window.location.href='index.php?page=tanggapan';
            </script>
            ";
    }
}
?>