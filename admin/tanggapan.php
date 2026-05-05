<?php
include '../config/koneksi.php';

$id = $_POST['id_pengaduan'];
$status = $_POST['status'];
$tanggapan = $_POST['tanggapan'];

// cek sudah ada atau belum
$cek = mysqli_query($conn, "SELECT * FROM tbl_tanggapan WHERE id_pengaduan='$id'");

if (mysqli_num_rows($cek) > 0) {
    // update
    mysqli_query($conn, "
        UPDATE tbl_tanggapan 
        SET status='$status', tanggapan='$tanggapan'
        WHERE id_pengaduan='$id'
    ");
} else {
    // insert
    mysqli_query($conn, "
        INSERT INTO tbl_tanggapan (id_pengaduan, status, tanggapan)
        VALUES ('$id', '$status', '$tanggapan')
    ");
}

header("Location: index.php?page=data_tanggapan");
exit;
?>