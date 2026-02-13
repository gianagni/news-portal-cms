<?php
include "../../config/koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM tb_kategori WHERE id_kategori='$id'");
header("location:tampil.php");
?>