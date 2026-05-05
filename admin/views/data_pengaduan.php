<?php
include '../config/koneksi.php';

// ===================== PROSES KIRIM TANGGAPAN =====================
if (isset($_POST['kirim_tanggapan'])) {
    $id_pengaduan = $_POST['id_pengaduan'];
    $tanggapan    = $_POST['tanggapan'];
    $status_baru  = $_POST['status']; // ambil dari dropdown
    $tgl          = date('Y-m-d');
    $id_petugas   = 1; // nanti pakai session

    // Validasi status yang diperbolehkan
    $allowed = ['menunggu', 'proses', 'selesai'];
    if (!in_array($status_baru, $allowed)) {
        $status_baru = 'menunggu';
    }

    // Insert tanggapan
    $stmt1 = mysqli_prepare($conn, "INSERT INTO tbl_tanggapan (id_pengaduan, tanggapan, tgl_tanggapan, id_petugas) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt1, "issi", $id_pengaduan, $tanggapan, $tgl, $id_petugas);
    mysqli_stmt_execute($stmt1);

    // Update status sesuai pilihan (BUKAN hardcoded 'selesai')
    $stmt2 = mysqli_prepare($conn, "UPDATE tb_pengaduan SET status = ? WHERE id_pengaduan = ?");
    mysqli_stmt_bind_param($stmt2, "si", $status_baru, $id_pengaduan);
    mysqli_stmt_execute($stmt2);

    echo "<script>alert('Tanggapan berhasil dikirim, status diperbarui menjadi $status_baru'); window.location='index.php?page=pengaduan';</script>";
}

// ===================== PROSES HAPUS PENGADUAN =====================
if (isset($_POST['hapus_pengaduan']) && isset($_POST['id_pengaduan'])) {
    $id_hapus = $_POST['id_pengaduan'];

    $stmt1 = mysqli_prepare($conn, "DELETE FROM tbl_tanggapan WHERE id_pengaduan = ?");
    mysqli_stmt_bind_param($stmt1, "i", $id_hapus);
    mysqli_stmt_execute($stmt1);

    $stmt2 = mysqli_prepare($conn, "DELETE FROM tb_pengaduan WHERE id_pengaduan = ?");
    mysqli_stmt_bind_param($stmt2, "i", $id_hapus);
    mysqli_stmt_execute($stmt2);

    echo "<script>alert('Pengaduan berhasil dihapus'); window.location='index.php?page=pengaduan';</script>";
}

// ===================== FILTER =====================
$where = [];
$params = [];
$types = "";
if (!empty($_GET['tgl'])) {
    $where[] = "p.tgl_pengaduan = ?";
    $params[] = $_GET['tgl'];
    $types .= "s";
}
if (!empty($_GET['bulan'])) {
    $where[] = "DATE_FORMAT(p.tgl_pengaduan, '%Y-%m') = ?";
    $params[] = $_GET['bulan'];
    $types .= "s";
}
if (!empty($_GET['nis'])) {
    $where[] = "p.nis = ?";
    $params[] = $_GET['nis'];
    $types .= "s";
}
if (!empty($_GET['kelas'])) {
    $where[] = "p.kelas = ?";
    $params[] = $_GET['kelas'];
    $types .= "s";
}
if (!empty($_GET['lokasi'])) {
    $where[] = "p.lokasi LIKE ?";
    $params[] = "%" . $_GET['lokasi'] . "%";
    $types .= "s";
}
if (!empty($_GET['id_kategori'])) {
    $where[] = "p.id_kategori = ?";
    $params[] = $_GET['id_kategori'];
    $types .= "i";
}
$where_sql = count($where) ? "WHERE " . implode(" AND ", $where) : "";

$sql = "
    SELECT p.*, 
           s.nama AS nama_siswa, 
           k.ket_kategori,
           t.tanggapan, 
           t.tgl_tanggapan
    FROM tb_pengaduan p
    LEFT JOIN tbl_siswa s ON s.nis = p.nis
    LEFT JOIN tb_kategori k ON k.id_kategori = p.id_kategori
    LEFT JOIN tbl_tanggapan t ON p.id_pengaduan = t.id_pengaduan
    $where_sql
    ORDER BY p.id_pengaduan DESC
";
$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>

<!-- Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Pengaduan & Tanggapan</h1>
</div>

<!-- FILTER FORM -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark">Filter Pengaduan</h6>
        <form method="GET" class="mt-2">
            <input type="hidden" name="page" value="pengaduan">
            <div class="row">
                <div class="col-md-2"><input type="date" name="tgl" class="form-control"
                        value="<?= htmlspecialchars($_GET['tgl'] ?? '') ?>"></div>
                <div class="col-md-2"><input type="month" name="bulan" class="form-control"
                        value="<?= htmlspecialchars($_GET['bulan'] ?? '') ?>"></div>
                <div class="col-md-2"><input type="text" name="nis" class="form-control" placeholder="NIS"
                        value="<?= htmlspecialchars($_GET['nis'] ?? '') ?>"></div>
                <div class="col-md-2"><input type="text" name="kelas" class="form-control" placeholder="Kelas"
                        value="<?= htmlspecialchars($_GET['kelas'] ?? '') ?>"></div>
                <div class="col-md-2"><input type="text" name="lokasi" class="form-control" placeholder="Lokasi"
                        value="<?= htmlspecialchars($_GET['lokasi'] ?? '') ?>"></div>
                <div class="col-md-2">
                    <select name="id_kategori" class="form-control">
                        <option value="">-- Kategori --</option>
                        <?php
                        $kategori = mysqli_query($conn, "SELECT * FROM tb_kategori");
                        while ($k = mysqli_fetch_assoc($kategori)) {
                            $selected = (!empty($_GET['id_kategori']) && $_GET['id_kategori'] == $k['id_kategori']) ? 'selected' : '';
                            echo "<option value='{$k['id_kategori']}' $selected>{$k['ket_kategori']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-12 mt-2">
                    <a href="index.php?page=pengaduan" class="btn btn-secondary">Reset</a>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
            <thead class="bg-success text-white">
                <tr>
                    <th>No</th>
                    <th>Nama Pengadu</th>
                    <th>Isi Pengaduan</th>
                    <th>Status</th>
                    <th>Tanggapan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($hasil) > 0) {
                    while ($data = mysqli_fetch_assoc($hasil)) {
                        $status = $data['status'];
                        $tanggapan_text = !empty($data['tanggapan']) ? htmlspecialchars($data['tanggapan']) : '-';
                        $id = $data['id_pengaduan'];
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($data['nama_pengadu']) ?></td>
                    <td><?= nl2br(htmlspecialchars($data['isi_pengaduan'])) ?></td>
                    <td>
                        <?php if ($status == 'selesai'): ?>
                        <span class='badge badge-success'>Selesai</span>
                        <?php elseif ($status == 'proses'): ?>
                        <span class='badge badge-warning'>Diproses</span>
                        <?php else: ?>
                        <span class='badge badge-secondary'>Menunggu</span>
                        <?php endif; ?>
                    </td>
                    <td><?= nl2br($tanggapan_text) ?></td>
                    <td>
                        <!-- Tombol Detail - memicu modal unik per baris -->
                        <button type="button" class="badge badge-primary" data-toggle="modal"
                            data-target="#detailModal<?= $id ?>">
                            Detail
                        </button>

                        <?php if ($status != 'selesai'): ?>
                        <button class="badge badge-info" data-toggle="modal" data-target="#tanggapanModal<?= $id ?>">
                            <i class="fa fa-reply"></i> Tanggapi
                        </button>
                        <?php else: ?>
                        <span class="badge badge-success">Sudah Ditanggapi</span>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- ========== MODAL DETAIL UNIK PER BARIS ========== -->
                <div class="modal fade" id="detailModal<?= $id ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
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
                                        <input type="text" name="kelas" class="form-control"
                                            value="<?= htmlspecialchars($data['kelas']) ?>" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Lokasi</label>
                                        <input type="text" class="form-control"
                                            value="<?= htmlspecialchars($data['lokasi']) ?>" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Kategori</label>
                                        <input type="text" class="form-control"
                                            value="<?= htmlspecialchars($data['ket_kategori'] ?? '-') ?>" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Tanggal Pengaduan</label>
                                        <input type="text" class="form-control" value="<?= $data['tgl_pengaduan'] ?>"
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
                                    <input type="text" class="form-control" value="<?= ucfirst($status) ?>" readonly>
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
                                </div>
                                <div class="mb-3">
                                    <label>Tanggapan (jika ada)</label>
                                    <textarea class="form-control" rows="3"
                                        readonly><?= htmlspecialchars($data['tanggapan'] ?? '-') ?></textarea>
                                </div>
                                <?php if (!empty($data['tgl_tanggapan'])): ?>
                                <div class="mb-3">
                                    <label>Tanggal Tanggapan</label>
                                    <input type="text" class="form-control" value="<?= $data['tgl_tanggapan'] ?>"
                                        readonly>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer">
                                <form method="POST" onsubmit="return confirm('Yakin hapus pengaduan ini?')">
                                    <input type="hidden" name="id_pengaduan" value="<?= $id ?>">
                                    <input type="hidden" name="hapus_pengaduan" value="1">
                                    <button type="submit" class="btn btn-danger">Hapus Pengaduan</button>
                                </form>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========== MODAL TANGGAPAN UNIK PER BARIS ========== -->
                <!-- MODAL TANGGAPAN per baris (dengan pilihan status) -->
                <div class="modal fade" id="tanggapanModal<?= $id ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">Tanggapi Pengaduan </h5>
                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="id_pengaduan" value="<?= $id ?>">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Nama Pengadu</label>
                                        <input type="text" class="form-control" readonly
                                            value="<?= htmlspecialchars($data['nama_pengadu']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Kelas</label>
                                        <input type="text" class="form-control" readonly
                                            value="<?= htmlspecialchars($data['kelas']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Lokasi</label>
                                        <input type="text" class="form-control" readonly
                                            value="<?= htmlspecialchars($data['lokasi']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Isi Pengaduan</label>
                                        <textarea class="form-control" readonly
                                            rows="3"><?= htmlspecialchars($data['isi_pengaduan']) ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Tanggapan</label>
                                        <textarea name="tanggapan" class="form-control" required rows="4"
                                            placeholder="Tulis tanggapan..."></textarea>
                                    </div>

                                    <!-- ========== DROPDOWN STATUS (3 OPSI) ========== -->
                                    <div class="mb-3">
                                        <label>Perbarui Status</label>
                                        <select name="status" class="form-control" required>
                                            <option value="menunggu"
                                                <?= ($data['status'] == 'menunggu') ? 'selected' : '' ?>>Menunggu
                                            </option>
                                            <option value="proses"
                                                <?= ($data['status'] == 'proses') ? 'selected' : '' ?>>Diproses</option>
                                            <option value="selesai"
                                                <?= ($data['status'] == 'selesai') ? 'selected' : '' ?>>Selesai</option>
                                        </select>
                                        <small class="text-muted">Pilih status terbaru untuk pengaduan ini</small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="kirim_tanggapan" class="btn btn-info">Kirim
                                        Tanggapan</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='10' class='text-center'>Belum ada data pengaduan</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>