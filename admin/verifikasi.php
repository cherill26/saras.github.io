<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['ver'])) {
    $id_pengaduan = $_POST['id_pengaduan'];
    $status = $_POST['status'];

    $query = mysqli_query($conn, "UPDATE tbl_pengaduan SET status = '$status' WHERE id_pengaduan = '$id_pengaduan'");

    echo "
        <script>
            alert('Data berhasil diverifikasi');
            window.location.href='index.php?page=tanggapan';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Data gagal diverifikasi');
        </script>
    ";
}

if (isset($_POST['tolak'])) {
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
        $update = mysqli_query($conn, "UPDATE tbl_pengaduan SET status = 'tolak' WHERE id_pengaduan = '$id_pengaduan'");
    }

    if (mysqli_affected_rows($conn) > 0) {
        echo "
            <script>
                alert('Pengaduan berhasil ditolak');
                window.location.href='index.php?page=tanggapan';
            </script>
            ";
    } else {
        echo "
            <script>
                alert('Pengaduan gagal ditolak');
            </script>
            ";
    }
}
?>
