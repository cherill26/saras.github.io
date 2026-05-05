<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<h1 class="h3 mb-4 text-gray-800">
    Halo, <?= $_SESSION['nama'] ?? 'User'; ?>!
</h1>


<div class="row">

    <!-- Card Tulis Laporan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tulis Laporan</div>
                    </div>
                    <div class="col-auto">
                        <a href="beranda.php?page=tambah_laporan" class="btn"><i
                                class="fas fa-pen-square fa-2x text-success"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Lihat Laporan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Lihat Laporan</div>
                    </div>
                    <div class="col-auto">
                        <a href="beranda.php?page=lihat_laporan" class="btn"><i
                                class="fas fa-folder-open fa-2x text-success"></i></a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>