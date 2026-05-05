<?php
require_once __DIR__ . '/../config/koneksi.php';

$where = [];

// filter tanggal
if (!empty($_GET['tgl'])) {
    $tgl = $_GET['tgl'];
    $where[] = "tgl_pengaduan = '$tgl'";
}

// filter bulan
if (!empty($_GET['bulan'])) {
    $bulan = $_GET['bulan']; // format: YYYY-MM
    $where[] = "DATE_FORMAT(tgl_pengaduan, '%Y-%m') = '$bulan'";
}

// filter nis
if (!empty($_GET['nis'])) {
    $nis = $_GET['nis'];
    $where[] = "tb_pengaduan.nis = '$nis'";
}

// filter kategori
if (!empty($_GET['id_kategori'])) {
    $id_kategori = $_GET['id_kategori'];
    $where[] = "tb_pengaduan.id_kategori = '$id_kategori'";
}

// gabungkan kondisi
$where_sql = "";
if (count($where) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where);
}

// query utama
$query = "
SELECT tb_pengaduan.*, tbl_siswa.nama AS nama_siswa
FROM tb_pengaduan
JOIN tbl_siswa ON tbl_siswa.nis = tb_pengaduan.nis
$where_sql
ORDER BY tgl_pengaduan DESC
";

$hasil = mysqli_query($conn, $query);
?>