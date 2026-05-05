
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nis      = $_POST['nis'];
    $nama     = $_POST['nama'];
     $kelas     = $_POST['kelas'];
    $username = $_POST['username'];
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
   

    // cek NIS
    $cek = mysqli_query($conn, "SELECT * FROM tbl_siswa WHERE nis='$nis'");

    if(mysqli_num_rows($cek) > 0){
        echo "NIS sudah terdaftar!";
        exit;
    }

    // simpan
    $simpan = mysqli_query($conn, "INSERT INTO tbl_siswa 
    (nis,nama,username,password,telp)
    VALUES
    ('$nis','$nama','$username','$kelas','$password')");

    if($simpan){
        header("Location: login.php");
        exit;
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }

}
  
?>