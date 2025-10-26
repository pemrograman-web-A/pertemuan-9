<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Siswa Baru</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Formulir Pendaftaran</h1>
            <h3>Siswa Baru ITS</h3>
        </header>

        <form action="proses-pendaftaran.php" method="POST">
            <fieldset>
                <legend>Data Diri</legend>
                <p>
                    <label for="nama">Nama Lengkap: </label>
                    <input type="text" name="nama" placeholder="Nama lengkap" required />
                </p>
                <p>
                    <label for="alamat">Alamat: </label>
                    <textarea name="alamat" required></textarea>
                </p>
                <p>
                    <label for="jenis_kelamin">Jenis Kelamin: </label>
                    <label class="radio-label"><input type="radio" name="jenis_kelamin" value="laki-laki" required> Laki-laki</label>
                    <label class="radio-label"><input type="radio" name="jenis_kelamin" value="perempuan"> Perempuan</label>
                </p>
                <p>
                    <label for="agama">Agama: </label>
                    <select name="agama" required>
                        <option value="">-- Pilih Agama --</option>
                        <option>Islam</option>
                        <option>Kristen</option>
                        <option>Katolik</option>
                        <option>Hindu</option>
                        <option>Budha</option>
                        <option>Lainnya</option>
                    </select>
                </p>
                <p>
                    <label for="sekolah_asal">Sekolah Asal: </label>
                    <input type="text" name="sekolah_asal" placeholder="Nama sekolah" required />
                </p>
                <p>
                    <input type="submit" value="Daftar" name="daftar" class="btn btn-primary" />
                </p>
            </fieldset>
        </form>

        <a href="index.php">[&larr;] Kembali ke Halaman Utama</a>
    </div>
</body>
</html>