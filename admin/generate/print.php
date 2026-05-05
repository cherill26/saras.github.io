<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once('../../config/koneksi.php');

$mpdf = new \Mpdf\Mpdf();

$sql = mysqli_query($conn, "SELECT * FROM tbl_pengaduan, tbl_tanggapan, tbl_masyarakat");


$html = '
<h1>Data Pengaduan</h1>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Judul Pengaduan</th>
            <th>Isi Pengaduan</th>
            <th>Tanggapan Pengaduan</th>
            <th>Foto</th>
        </tr>
    </thead>
    <tbody>
        <tr>';
        $i = 1;
        while ($data = mysqli_fetch_assoc($sql)) {
            $html .= '<td>' . $i . '</td>';
            $html .= '<td>' . $data['nama'] . '</td>';
            $html .= '<td>' . $data['tgl_pengaduan'] . '</td>';
            $html .= '<td>' . $data['jdl_pengaduan'] . '</td>';
            $html .= '<td>' . $data['isi_pengaduan'] . '</td>';
            $html .= '<td>' . $data['tanggapan'] . '</td>';
            $html .= '<td><img src="img/' . $data['foto'] . '" alt="foto gagal dimuat" class="img-thumbnail" width="150px"></td>';
            $i++;
        }
    
$html .= '</tr>
</tbody>
</table>';


$mpdf->WriteHTML($html);
$mpdf->Output();
?>
