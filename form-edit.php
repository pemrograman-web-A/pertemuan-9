<?php
include("config.php");

// Kalau tidak ada id di query string
if(!isset($_GET['id'])){
    header('Location: index.php');
}

// Ambil id dari query string
$id = $_GET['id'];

// Buat query untuk ambil data dari database
$sql = "SELECT * FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

// Jika data yang di-edit tidak ditemukan
if(mysqli_num_rows($query) < 1){
    die("Data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Edit Siswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Formulir Edit Siswa</h1>
            <h3>Institut Teknologi Sepuluh Nopember</h3>
        </header>

        <form action="proses-edit.php" method="POST">
            <fieldset>
                <legend>Edit Data Siswa</legend>

                <input type="hidden" name="id" value="<?php echo $siswa['id'] ?>" />

                <p>
                    <label for="nama">Nama Lengkap: </label>
                    <input type="text" name="nama" placeholder="Nama lengkap" value="<?php echo $siswa['nama'] ?>" required />
                </p>
                <p>
                    <label for="alamat">Alamat: </label>
                    <textarea name="alamat" required><?php echo $siswa['alamat'] ?></textarea>
                </p>
                <p>
                    <label for="jenis_kelamin">Jenis Kelamin: </label>
                    <?php $jk = $siswa['jenis_kelamin']; ?>
                    <label class="radio-label"><input type="radio" name="jenis_kelamin" value="laki-laki" <?php echo ($jk == 'laki-laki') ? "checked" : "" ?> required> Laki-laki</label>
                    <label class="radio-label"><input type="radio" name="jenis_kelamin" value="perempuan" <?php echo ($jk == 'perempuan') ? "checked" : "" ?>> Perempuan</label>
                </p>
                <p>
                    <label for="agama">Agama: </label>
                    <?php $agama = $siswa['agama']; ?>
                    <select name="agama" required>
                        <option <?php echo ($agama == 'Islam') ? "selected" : "" ?>>Islam</option>
                        <option <?php echo ($agama == 'Kristen') ? "selected" : "" ?>>Kristen</option>
                        <option <?php echo ($agama == 'Katolik') ? "selected" : "" ?>>Katolik</option>
                        <option <?php echo ($agama == 'Hindu') ? "selected" : "" ?>>Hindu</option>
                        <option <?php echo ($agama == 'Budha') ? "selected" : "" ?>>Budha</option>
                        <option <?php echo ($agama == 'Lainnya') ? "selected" : "" ?>>Lainnya</option>
                    </select>
                </p>
                <p>
                    <label for="sekolah_asal">Sekolah Asal: </label>
                    <input type="text" name="sekolah_asal" placeholder="Nama sekolah" value="<?php echo $siswa['sekolah_asal'] ?>" required />
                </p>
                <p>
                    <input type="submit" value="Simpan Perubahan" name="simpan" class="btn btn-primary" />
                </p>
            </fieldset>
        </form>

        <a href="index.php">[&larr;] Kembali ke Halaman Utama</a>
    </div>
</body>
</html>