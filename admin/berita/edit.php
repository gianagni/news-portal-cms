<?php
include "../../config/koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_berita WHERE id_berita='$id'"));

if (isset($_POST['update'])) {
    $judul    = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $isi      = $_POST['isi'];
    $gambar   = $_FILES['gambar']['name'];

    if ($gambar != "") {
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../../assets/uploads/" . $gambar);
        mysqli_query($koneksi, "UPDATE tb_berita SET judul='$judul', id_kategori='$kategori', isi='$isi', gambar='$gambar' WHERE id_berita='$id'");
    } else {
       
        mysqli_query($koneksi, "UPDATE tb_berita SET judul='$judul', id_kategori='$kategori', isi='$isi' WHERE id_berita='$id'");
    }
    header("location:tampil.php");
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
    <h3>Edit Berita</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="<?php echo $data['judul']; ?>">
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                <?php
                $sql_kat = mysqli_query($koneksi, "SELECT * FROM tb_kategori");
                while($k = mysqli_fetch_array($sql_kat)){
                    $selected = ($k['id_kategori'] == $data['id_kategori']) ? "selected" : "";
                    echo "<option value='".$k['id_kategori']."' $selected>".$k['kategori']."</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Isi</label>
            <textarea name="isi" class="form-control" rows="5"><?php echo $data['isi']; ?></textarea>
        </div>
        <div class="mb-3">
            <label>Ganti Gambar (Biarkan kosong jika tidak diganti)</label>
            <br>
            <img src="../../assets/uploads/<?php echo $data['gambar']; ?>" width="100" class="mb-2">
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</div>