<?php
include 'config/koneksi.php';

// Hapus data tanggapan
if (isset($_POST['hapus_pengaduan'])) {
    $id = $_POST['id_pengaduan'];
    $query = mysqli_query($conn, "SELECT * FROM tbl_pengaduan WHERE id_pengaduan = '$id'");
    $data =  mysqli_fetch_array($query);

    else {
        echo "
                <script>
                    alert('Data gagal dihapus');
                    window.location.href='index.php?page=tanggapan;
                </script>
            ";
    }
}

?>