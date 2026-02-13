<?php
include "../../config/koneksi.php";

$id = $_GET['id'];

session_start();
if ($id == $_SESSION['id_user']) {
    echo "<script>alert('Tidak dapat menghapus akun yang sedang digunakan!'); window.location='tampil.php';</script>";
} else {
    mysqli_query($koneksi, "DELETE FROM tb_user WHERE id_user='$id'");
    header("location:tampil.php");
}
?>