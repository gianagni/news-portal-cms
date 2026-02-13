<?php
include "../../config/koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_kategori WHERE id_kategori='$id'"));

if(isset($_POST['update'])){
    $kategori = $_POST['kategori'];
    mysqli_query($koneksi, "UPDATE tb_kategori SET kategori='$kategori' WHERE id_kategori='$id'");
    header("location:tampil.php");
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
    <h3>Edit Kategori</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="kategori" class="form-control" value="<?php echo $data['kategori']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</div>