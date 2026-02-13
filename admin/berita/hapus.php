<?php
include "../../config/koneksi.php";
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM tb_berita WHERE id_berita='$id'");
header("location:tampil.php");
?>