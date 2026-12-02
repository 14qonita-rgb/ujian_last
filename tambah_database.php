<?php include "koneksi.php"; ?>
<form action="Proses_simpan.php" method="post" enctype="multipart/form-data">
<table border="1" cellpadding="15" cellspacing="0" width="500"><tr><td>
<table cellpadding="8" width="100%">
<tr><td width="180">Masukan kompetensi</td><td>
<select name="kode">
<?php
$h = mysqli_query($link, "SELECT * FROM kategori_kelompok");
while ($d = mysqli_fetch_array($h)) echo "<option value='$d[1]'>$d[2]</option>";
?>
</select></td></tr>
<tr><td>Masukan Nis</td><td><input type="text" name="nis" size="15"></td></tr>
<tr><td>Masukan Nama</td><td><input type="text" name="nama" size="30"></td></tr>
<tr><td>Masukan Tahun angkatan</td><td><input type="text" name="tahun_angkatan" size="6"></td></tr>
<tr><td>Upload File foto</td><td><input type="file" name="file_foto"></td></tr>
<tr><td></td><td><br><input type="submit" value="Simpan"></td></tr>
</table></td></tr></table>
</form>