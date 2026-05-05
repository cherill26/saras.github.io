<?php
// mengaktifkan session hp
session_start();
// koneksi database
include '../config/koneksi.php';

if (isset($_POST["login_admin"])) {
    // Jika tombol login di klik
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Masukkan ke database
    $login = mysqli_query($conn, "SELECT * FROM tbl_petugas WHERE username = '$username' AND password = '$password'");
    $cek = mysqli_num_rows($login);


    if ($cek > 0) {
        $data = mysqli_fetch_assoc($login);

        $_SESSION['username'] = $username;
        $_SESSION['nama_petugas'] = $data['nama_petugas'];
        $_SESSION['id_petugas'] = $data['id_petugas'];
        $_SESSION['level'] = $data['level'];
        $_SESSION['status'] = "login";
        header("location:index.php");

        /* $data = mysqli_fetch_assoc($result);
        
        // Verifikasi password  
        if (password_verify($password, $data["password"])) {
            header('location:index.php');
        } */
    } else {
        echo "
                <script>
                    alert('Username atau Password Salah');
                </script>
            ";
        header("location:login_admin.php");
    }
}
?>