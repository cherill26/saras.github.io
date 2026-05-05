<?php
// mengaktifkan session hp
session_start();
// koneksi database
include 'config/koneksi.php';

if (isset($_POST["login"])) {
    // Jika tombol login di klik

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Masukkan ke database
    $result = mysqli_query($conn, "SELECT * FROM tbl_siswa WHERE username = '$username'");
    $cek = mysqli_num_rows($result);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($result);

        // Verifikasi password
        if (password_verify($password, $data['password'])) {
            $_SESSION['nis'] = $data['nis'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['status'] = "login";
            header('location:beranda.php');
        } else {
            echo "
            <script>
                alert('Username Atau Password Salah');
                window.location.href='login.php';
            </script>
        ";
        }
    } else {
        echo "
            <script>
                alert('Login Gagal, Akun Anda Belum Terdaftar');
                window.location.href='login.php';
            </script>
        ";
    }
}
