<?php
include '../config/koneksi.php';

if (isset($_POST['hapus_pengaduan'])) {

    $id = $_POST['id_pengaduan'];

    // Hapus tanggapan dulu (biar tidak error relasi)
    $hapus_tanggapan = mysqli_query($conn, 
        "DELETE FROM tbl_tanggapan WHERE id_pengaduan = '$id'"
    );

    // Hapus pengaduan
    $hapus_pengaduan = mysqli_query($conn, 
        "DELETE FROM tb_pengaduan WHERE id_pengaduan = '$id'"
    );

    if ($hapus_pengaduan) {
        echo "<script>
                alert('Data berhasil dihapus');
                window.location.href='';
              </script>";
    } else {
        echo "<script>
                alert('Gagal hapus: " . mysqli_error($conn) . "');
              </script>";
    }
}
?>