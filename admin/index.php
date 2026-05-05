<?php
include("auth.php");
require_once('../config/koneksi.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Saras - Admin Dashboard</title>

    <!-- Custom fonts -->
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles -->
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar (tidak berubah) -->
        <ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="">
                <div class="sidebar-brand-icon"><i class="fas fa-home"></i></div>
                <div class="sidebar-brand-text mx-3">Saras</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item"><a class="nav-link" href="?page=dashboard"><i class="fas fa-fw fa-inbox"></i><span>Dashboard</span></a></li>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Data admin</div>
            <li class="nav-item"><a class="nav-link" href="?page=pengaduan"><i class="fas fa-fw fa-comment-alt"></i><span>Data pengaduan</span></a></li>
            <div class="sidebar-heading">Fasilitas</div>
            <li class="nav-item"><a class="nav-link" href="?page=petugas"><i class="fas fa-fw fa-comment-alt"></i><span>Data Petugas</span></a></li>
            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar (tidak berubah) -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"><i class="fas fa-search fa-fw"></i></a>
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for...">
                                        <div class="input-group-append"><button class="btn btn-primary" type="button"><i class="fas fa-search fa-sm"></i></button></div>
                                    </div>
                                </form>
                            </div>
                        </li>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= $_SESSION['nama_petugas']; ?></span>
                                <img class="img-profile rounded-circle" src="../assets/img/undraw_profile.svg">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#profileModal"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout</a>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">
                    <?php 
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                            switch ($page) {
                                case 'pengaduan':
                                    include "views/data_pengaduan.php";
                                    break;
                                case 'petugas':
                                    include "views/data_petugas.php";
                                    break;                           
                                default:
                                    include "views/dashboard.php";
                                    break;
                            }
                        } else {
                            include "views/dashboard.php";
                        }
                    ?>
                </div>
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Saras - Aplikasi Pelaporan Pengaduan Sarana Sekolah 2026</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Profile Admin</h5><button class="close" type="button" data-dismiss="modal"><span>×</span></button></div>
                <div class="modal-body">
                    <form>
                        <?php
                        $id = $_SESSION['id_petugas'];
                        $petugas = mysqli_query($conn, "SELECT * FROM tbl_petugas WHERE id_petugas='$id'");
                        $data = mysqli_fetch_array($petugas);
                        ?>
                        <div class="row">
                            <div class="col align-self-center"><div class="form-group text-center"><label><img src="../assets/img/undraw_profile.svg" class="img-thumbnail rounded-circle" width="180px"></label></div></div>
                            <div class="col">
                                <div class="form-group"><h6 class="font-weight-bold text-primary">Nama :</h6><p><?= $data['nama_petugas']; ?></p></div>
                                <div class="form-group"><h6 class="font-weight-bold text-primary">username :</h6><p><?= $data['username']; ?></p></div>
                                <div class="form-group"><h6 class="font-weight-bold text-primary">No Telepon :</h6><p><?= $data['telp']; ?></p></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Cancel</button></div>
            </div>
        </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Anda yakin ingin keluar?</h5><button class="close" type="button" data-dismiss="modal"><span>×</span></button></div>
                <div class="modal-body">Klik "Log Out" untuk mengakhiri sesi admin</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="logout_admin.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== SEMUA SCRIPT DIPINDAHKAN KE SINI (SETELAH HTML) ========== -->
    <!-- 1. jQuery (hanya satu kali, versi stabil) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- 2. Bootstrap JS (bundle sudah termasuk Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- 3. Plugin tambahan (Easing, SB Admin 2, DataTables) -->
    <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../assets/js/sb-admin-2.min.js"></script>
    <script src="../assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="../assets/js/demo/datatables-demo.js"></script>

    <!-- 4. Script custom untuk modal delete (pastikan ID modal dan field sesuai) -->
    <script>
        $(document).ready(function() {
            // Event untuk modal delete (jika menggunakan deleteModal)
            $('#deleteModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var nama = button.data('nama');
                $(this).find('#id_hapus').val(id);
                $(this).find('#nama_pengadu').text(nama);
            });
        });
    </script>
</body>
</html>