<?php
session_start();

if(!isset($_SESSION['nis'])) {
    echo "<script>
        alert('Silakan login / register terlebih dahulu!');
        window.location='login.php';
    </script>";
    exit;
}

include 'config/koneksi.php';
    require_once('config/koneksi.php');

    if (isset($_POST["submit"])) {
    $nama_pengadu = $_POST['nama_pengadu'];                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        
    $nis = $_POST['nis'];
    $isi_pengaduan = $_POST['isi_pengaduan'];
    $tgl_pengaduan = $_POST['tgl_pengaduan'];
   
  mysqli_query($conn, "INSERT INTO tb_pengaduan 
(nama_pengadu, nis, isi_pengaduan, tgl_pengaduan) 
VALUES (
    '$nama_pengadu',
    '$nis',
    '$isi_pengaduan',
    '$tgl_pengaduan'
)");

        if (mysqli_affected_rows($conn)>0) {
            echo "
            <script>
                alert('Laporan berhasil dikirim');
                document.location.href='beranda.php?page=lihat_laporan';
            </script>
            ";
        } else {
            echo "
            <script>
                alert('Laporan gagal terkirim');
            </script>
            ";
        }
    }

    ?>