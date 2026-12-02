<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "koneksi.php";

if (!isset($_GET['no'])) {
    die("Buka lewat tombol edit di tampil_modi_database.php");
}
$no = (int)$_GET['no'];

// kalau tombol update ditekan
if (isset($_POST['update'])) {
    $kode  = mysqli_real_escape_string($link, $_POST['kode']);
    $nis   = mysqli_real_escape_string($link, $_POST['nis']);
    $nama  = mysqli_real_escape_string($link, $_POST['nama']);
    $tahun = (int)$_POST['tahun_angkatan'];

    // ambil nama kompetensi dari kode
    $cari = mysqli_query($link, "SELECT * FROM kategori_kelompok WHERE kode='$kode'");
    $k = mysqli_fetch_array($cari);
    $kompetensi = $k[2];

    mysqli_query($link, "UPDATE nama_kelas SET kode='$kode', kompetensi='$kompetensi',
                         nis='$nis', nama='$nama', tahun_angkatan='$tahun' WHERE no='$no'");

    // foto diganti hanya kalau memilih file baru
    $foto = basename($_FILES['file_foto']['name']);
    if ($foto != "") {
        if (!is_dir("foto")) {
            mkdir("foto");
        }
        $foto = str_replace(" ", "_", $foto);
        move_uploaded_file($_FILES['file_foto']['tmp_name'], "foto/" . $foto);
        mysqli_query($link, "UPDATE nama_kelas SET file_foto='$foto' WHERE no='$no'");
    }

    header("Location: tampil_modi_database.php");
    exit;
}

$hasil = mysqli_query($link, "SELECT * FROM nama_kelas WHERE no='$no'");
$databaris = mysqli_fetch_array($hasil);
?>
<h2>Edit Data Siswa</h2>
<form method="post" enctype="multipart/form-data">
    Kompetensi
    <select name="kode">
        <?php
        $hasil2 = mysqli_query($link, "SELECT * FROM kategori_kelompok");
        while ($baris = mysqli_fetch_array($hasil2)) {
            if ($baris[1] == $databaris[1]) {
                echo "<option value='" . $baris[1] . "' selected>" . $baris[2] . "</option>";
            } else {
                echo "<option value='" . $baris[1] . "'>" . $baris[2] . "</option>";
            }
        }
        ?>
    </select><br><br>
    Nis <input type="text" name="nis" value="<?php echo $databaris[3]; ?>"><br><br>
    Nama <input type="text" name="nama" value="<?php echo htmlspecialchars($databaris[4]); ?>"><br><br>
    Tahun angkatan <input type="text" name="tahun_angkatan" size="5" value="<?php echo $databaris[5]; ?>"><br><br>
    Foto saat ini: <?php echo $databaris[6]; ?><br><br>
    Ganti foto <input type="file" name="file_foto"><br><br>
    <input type="submit" name="update" value="Update">
</form>