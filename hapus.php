<?php

include("config.php");

if(isset($_GET['id'])){

    // Ambil id dari query string
    $id = $_GET['id'];

    // Buat query hapus
    $sql = "DELETE FROM calon_siswa WHERE id=$id";
    $query = mysqli_query($db, $sql);

    // Apakah query hapus berhasil?
    if($query){
        header('Location: index.php?status=hapussukses');
    } else {
        header('Location: index.php?status=gagal');
    }

} else {
    die("Akses dilarang...");
}

?>