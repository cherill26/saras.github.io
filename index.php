<!-- Koneksi -->
<?php
require_once('config/koneksi.php');
?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Saras - Sistem Pengaduan Sarana Sekolah</title>

    <!-- Custom fonts for this template -->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            padding-top: 3.5rem;
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-md navbar-light  bg-white topbar mb-4 fixed-top shadow">
        <div class="container">
            <i class="fas fa-home fa-2x text-success mr-2"></i>
            <a class="navbar-brand text-success font-weight-bold" href="index.php">SARAS</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarsExampleDefault">
                <ul class="navbar-nav ml-auto mr-3">
                    <li class="nav-item ">
                        <a class="nav-link text-dark" href="?page=home">Home <span class="sr-only">(current)</span></a>
                    </li>
                   
                    </li>
                </ul>

                <!-- Register Button -->
                <div class="btn-group mr-2">
                    <a class="btn btn-sm btn-success bg-gradient-success" href="register.php">
                        Register
                    </a>
                </div>

                <!-- Login Button -->
                <div class="btn-group ">
                    <a class="btn btn-sm btn-success bg-gradient-success" href="login.php">
                        Login
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <main role="main">

    <?php 
        if (isset($_GET['page'])) {
            $page = $_GET['page'];

            switch ($page) {
                case 'home':
                    include "views/home.php";
                    break;

                case 'laporan':
                    include "views/laporan.php";
                    break;

                default:
                    include "views/home.php";
                    break;
            }
        } else {
            include "views/home.php";
        }
    ?>
    
    </main>

    <footer class="container">
        <p>&copy; Company 2026-2027</p>
    </footer>

    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>

</body>

</html>