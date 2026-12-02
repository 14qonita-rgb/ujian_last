<?php
include_once "koneksi.php";
$hasil = mysqli_query($link, "SELECT * FROM nama_kelas");

echo "<h2>Tampil Modify</h2><table border='1' cellpadding='5' cellspacing='0'><tr>
<th>no</th><th>kode</th><th>kompetensi</th><th>nis</th><th>nama</th><th>tahun_angkatan</th>
<th>file_foto</th><th>Modify</th></tr>";
$no = 1;
while ($d = mysqli_fetch_assoc($hasil)) {
    $foto = foto_src($d);
    $img = ($foto != "") ? "<img src='$foto' width='60'>" : "-";
    echo "<tr><td>" . $no++ . "</td><td>{$d['kode']}</td><td>{$d['kompetensi']}</td>
    <td>{$d['nis']}</td>
<td>{$d['nama']}</td><td>{$d['tahun_angkatan']}</td><td>$img</td><td>
<a href='delete.php?no={$d['no']}' onclick=\"return confirm('Yakin hapus?')\">delete</a>
<a href='edit.php?no={$d['no']}'>edit</a></td></tr>";
}
echo "</table><br><a href='main1.php'>Kembali</a>";