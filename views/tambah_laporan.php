<?php
// Perbaiki path ke koneksi (karena file di folder views)
include dirname(__DIR__) . '/config/koneksi.php';

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $nama_pengadu  = $_POST['nama_pengadu'];
    $nis           = $_POST['nis'];
    $kelas         = $_POST['kelas'];
    $lokasi        = $_POST['lokasi'];
    $isi_pengaduan = $_POST['isi_pengaduan'];
    $tgl           = $_POST['tgl_pengaduan'];
    $id_kategori   = $_POST['id_kategori'];
    $status        = 'menunggu';
    
    // ========== PROSES UPLOAD FOTO ==========
    $foto_nama = '';
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        // Buat folder uploads jika belum ada
        $target_dir = dirname(__DIR__) . '/uploads/';
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Ambil ekstensi file
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        
        // Buat nama file unik
        $foto_nama = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $foto_nama;
        
        // Upload file
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            // Upload berhasil
        } else {
            echo "<script>alert('Gagal upload foto');</script>";
        }
    }

    // Query dengan prepared statement (AMAN)
    $query = "INSERT INTO tb_pengaduan (nama_pengadu, nis, kelas, lokasi, isi_pengaduan, tgl_pengaduan, id_kategori, status, foto) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sissssiss", $nama_pengadu, $nis, $kelas, $lokasi, $isi_pengaduan, $tgl, $id_kategori, $status, $foto_nama);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Laporan berhasil dikirim!');</script>";
    } else {
        echo "<script>alert('Gagal menyimpan laporan: " . mysqli_error($conn) . "');</script>";
    }
    mysqli_stmt_close($stmt);
}

// Ambil data kategori untuk dropdown
$query_kategori = "SELECT * FROM tb_kategori";
$kategori = mysqli_query($conn, $query_kategori);
?>

<h1 class="h3 mb-4 text-gray-800">Buat Laporan</h1>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow">
            <div class="card-header py-3">
                <div class="row row-cols-2">
                    <div class="col">
                        <h6 class="m-0 font-weight-bold text-dark">Form Laporan Pengaduan</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="" enctype="multipart/form-data">
                    <!-- Nama -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Nama Lengkap</label>
                        <input type="text" name="nama_pengadu" class="form-control" required
                            placeholder="Masukkan nama Anda">
                    </div>

                    <!-- Kelas -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Kelas</label>
                        <input type="text" name="kelas" class="form-control" required placeholder="Contoh: XI RPL 2">
                    </div>

                    <!-- NIS -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">NIS</label>
                        <input type="number" name="nis" class="form-control" required placeholder="Nomor Induk Siswa">
                    </div>

                    <!-- Tanggal -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Tanggal Pengaduan</label>
                        <input type="date" name="tgl_pengaduan" class="form-control" required
                            value="<?= date('Y-m-d') ?>">
                    </div>

                    <!-- Lokasi -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Lokasi Kejadian</label>
                        <input type="text" name="lokasi" class="form-control" required
                            placeholder="Contoh: Lab Komputer, Aula, Kelas 5">
                    </div>

                    <!-- Isi / Keterangan -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Isi / Keterangan</label>
                        <textarea name="isi_pengaduan" class="form-control" rows="4" required
                            placeholder="Jelaskan laporan Anda secara detail..."></textarea>
                    </div>

                    <!-- Kategori -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Kategori</label>
                        <select name="id_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while ($k = mysqli_fetch_assoc($kategori)) : ?>
                            <option value="<?= $k['id_kategori'] ?>">
                                <?= htmlspecialchars($k['ket_kategori']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- FORM FOTO SEDERHANA -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Foto Bukti</label>
                        <input type="file" class="form-control-file" name="foto" id="foto" accept="image/*" required>
                        <small class="text-muted">Format: JPG, PNG, GIF (Max 5MB)</small>
                        <div id="preview_foto" class="mt-2"></div>
                    </div>

                    <div class="pt-4 pb-2">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button class="btn btn-success" type="submit" name="submit">Kirim Pengaduan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Preview Foto Sederhana -->
<script>
document.getElementById('foto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('preview_foto');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            preview.innerHTML = `<img src="${event.target.result}" class="img-thumbnail" style="max-height: 200px;">`;
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
});
</script>