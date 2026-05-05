<?php   
// Mulai session jika belum
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
// include '../config/koneksi.php';

// =====================================================
// SOLUSI UNTUK MASALAH SESSION NIS
// =====================================================

// Cek session NIS dari berbagai kemungkinan
$nis = '';

// 1. Cek dari session 'nis'
if (isset($_SESSION['nis']) && !empty($_SESSION['nis'])) {
    $nis = $_SESSION['nis'];
}
// 2. Cek dari session 'user_id' atau 'id'
else if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    $nis = $_SESSION['user_id'];
}
// 3. Cek dari session 'username' (ambil dari database)
else if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $query_user = "SELECT nis FROM tbl_siswa WHERE username = ?";
    $stmt_user = mysqli_prepare($conn, $query_user);
    mysqli_stmt_bind_param($stmt_user, "s", $username);
    mysqli_stmt_execute($stmt_user);
    $result_user = mysqli_stmt_get_result($stmt_user);
    if ($row_user = mysqli_fetch_assoc($result_user)) {
        $nis = $row_user['nis'];
        $_SESSION['nis'] = $nis;
    }
}
// 4. Cek dari cookie (opsional)
else if (isset($_COOKIE['user_nis']) && !empty($_COOKIE['user_nis'])) {
    $nis = $_COOKIE['user_nis'];
    $_SESSION['nis'] = $nis;
}

// Jika NIS masih kosong, coba ambil dari database berdasarkan nama (fallback terakhir)
if (empty($nis) && isset($_SESSION['nama'])) {
    $nama = $_SESSION['nama'];
    $query_nama = "SELECT nis FROM tbl_siswa WHERE nama = ? LIMIT 1";
    $stmt_nama = mysqli_prepare($conn, $query_nama);
    mysqli_stmt_bind_param($stmt_nama, "s", $nama);
    mysqli_stmt_execute($stmt_nama);
    $result_nama = mysqli_stmt_get_result($stmt_nama);
    if ($row_nama = mysqli_fetch_assoc($result_nama)) {
        $nis = $row_nama['nis'];
        $_SESSION['nis'] = $nis;
    }
}

// Jika tetap kosong, tampilkan form login alternatif
if (empty($nis)) {
    ?>
<div class="alert alert-danger">
    <h5><i class="fas fa-exclamation-triangle"></i> Session Bermasalah!</h5>
    <p>NIS tidak ditemukan di session. Silakan pilih nama Anda:</p>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark">Pilih Nama Siswa</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="form-group">
                <label>Pilih Nama Anda</label>
                <select name="pilih_nis" class="form-control" required>
                    <option value="">-- Pilih Nama --</option>
                    <?php
                        $query_siswa = "SELECT nis, nama, kelas FROM tbl_siswa ORDER BY nama";
                        $result_siswa = mysqli_query($conn, $query_siswa);
                        while ($siswa = mysqli_fetch_assoc($result_siswa)) {
                            echo "<option value='{$siswa['nis']}'>{$siswa['nama']} - {$siswa['kelas']} (NIS: {$siswa['nis']})</option>";
                        }
                        ?>
                </select>
            </div>
            <button type="submit" name="set_session" class="btn btn-primary">Lihat Laporan Saya</button>
        </form>
    </div>
</div>
<?php
    
    // Proses pemilihan manual
    if (isset($_POST['set_session']) && !empty($_POST['pilih_nis'])) {
        $_SESSION['nis'] = $_POST['pilih_nis'];
        echo "<script>location.reload();</script>";
    }
    exit;
}

// =====================================================
// Jika NIS ditemukan, lanjutkan query
// =====================================================

// Query dengan prepared statement - PERBAIKI ALIAS
$query = "
   SELECT p.*, 
       s.nama, 
       s.kelas AS kelas_siswa, 
       k.ket_kategori AS nama_kategori
    FROM tb_pengaduan p
    JOIN tbl_siswa s ON s.nis = p.nis
    LEFT JOIN tb_kategori k ON k.id_kategori = p.id_kategori
    WHERE p.nis = ?
    ORDER BY p.id_pengaduan DESC
";

$stmt = mysqli_prepare($conn, $query);
if (!$stmt) {
    die("Prepare error: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "i", $nis);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

if (!$hasil) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">Laporan Pengaduan Saya</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark">Daftar Pengaduan yang Diajukan</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Isi Pengaduan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if (mysqli_num_rows($hasil) > 0):
                        while ($data = mysqli_fetch_assoc($hasil)) :
                            $status = $data['status'];
                            $id_pengaduan = $data['id_pengaduan'];
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($data['nama'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></td>
                        <td><?= htmlspecialchars(substr($data['isi_pengaduan'], 0, 80)) ?>...</td>
                        <td>
                            <?php if ($status == 'selesai'): ?>
                            <span class='badge badge-success'>Selesai</span>
                            <?php elseif ($status == 'proses'): ?>
                            <span class='badge badge-warning'>Diproses</span>
                            <?php else: ?>
                            <span class='badge badge-secondary'>Menunggu</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                data-target="#modal<?= $id_pengaduan ?>">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                        </td>
                    </tr>

                    <!-- MODAL DETAIL -->
                    <div class="modal fade" id="modal<?= $id_pengaduan ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title">Detail Pengaduan </h5>
                                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Nama Pengadu</label>
                                            <input type="text" class="form-control"
                                                value="<?= htmlspecialchars($data['nama_pengadu']) ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label>NIS</label>
                                            <input type="text" class="form-control"
                                                value="<?= htmlspecialchars($data['nis']) ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Kelas</label>
                                            <input type="text" class="form-control"
                                                value="<?= htmlspecialchars($data['kelas_siswa']) ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Lokasi</label>
                                            <input type="text" class="form-control"
                                                value="<?= htmlspecialchars($data['lokasi'] ?: '-') ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label>Kategori</label>
                                            <!-- PERBAIKAN: Gunakan nama_kategori -->
                                            <input type="text" class="form-control"
                                                value="<?= htmlspecialchars($data['nama_kategori'] ?? '-') ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Tanggal Pengaduan</label>
                                            <input type="text" class="form-control"
                                                value="<?= date('d/m/Y', strtotime($data['tgl_pengaduan'])) ?>"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Isi Pengaduan</label>
                                        <textarea class="form-control" rows="4"
                                            readonly><?= htmlspecialchars($data['isi_pengaduan']) ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Status</label>
                                        <input type="text" class="form-control" value="<?= ucfirst($status) ?>"
                                            readonly>
                                    </div>
                                    <div class="mb-3">
                                        <div class="mb-3">
                                        <label>Foto Bukti</label>
                                        <div>
                                             <?php 
        $foto = $data['foto'] ?? '';
        if (!empty($foto)):
            // Cek beberapa kemungkinan lokasi foto
            if (file_exists('../uploads/' . $foto)) {
                $foto_path = '../uploads/' . $foto;
            } elseif (file_exists('../img/' . $foto)) {
                $foto_path = '../img/' . $foto;
            } else {
                $foto_path = '';
            }
            
            if ($foto_path):
        ?>
                                            <img src="<?= $foto_path ?>" class="img-fluid img-thumbnail"
                                                style="max-height: 250px;" alt="Foto Pengaduan">
                                            <?php else: ?>
                                            <span class="text-muted">File foto tidak ditemukan</span>
                                            <?php endif; ?>
                                            <?php else: ?>
                                            <span class="text-muted">Tidak ada foto</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <h6 class="font-weight-bold">Tanggapan Admin:</h6>
                                    <?php
                                    $stmt_tanggap = mysqli_prepare($conn, "SELECT tanggapan, tgl_tanggapan FROM tbl_tanggapan WHERE id_pengaduan = ? ORDER BY id_tanggapan DESC LIMIT 1");
                                    if ($stmt_tanggap) {
                                        mysqli_stmt_bind_param($stmt_tanggap, "i", $id_pengaduan);
                                        mysqli_stmt_execute($stmt_tanggap);
                                        $result_tanggap = mysqli_stmt_get_result($stmt_tanggap);
                                        $tanggapan = mysqli_fetch_assoc($result_tanggap);
                                        mysqli_stmt_close($stmt_tanggap);

                                        if ($tanggapan && !empty($tanggapan['tanggapan'])) {
                                            echo "<div class='alert alert-info'>";
                                            echo "<p>" . nl2br(htmlspecialchars($tanggapan['tanggapan'])) . "</p>";
                                            echo "<small class='text-muted'>Ditanggapi pada: " . date('d/m/Y', strtotime($tanggapan['tgl_tanggapan'])) . "</small>";
                                            echo "</div>";
                                        } else {
                                            echo "<div class='alert alert-secondary'>Belum ada tanggapan dari admin</div>";
                                        }
                                    } else {
                                        echo "<div class='alert alert-danger'>Error mengambil tanggapan</div>";
                                    }
                                    ?>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php 
                        endwhile;
                    else: 
                    ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle"></i> Belum ada pengaduan yang Anda ajukan.
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>