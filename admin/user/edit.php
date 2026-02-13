<?php
include "../../config/koneksi.php";
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user='$id'");
$data = mysqli_fetch_array($query);

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $level    = $_POST['level'];
    $status   = $_POST['status'];
    $password = $_POST['password'];

    // Logika jika password diubah atau tidak
    if ($password != "") {
        $pass_hash = md5($password);
        mysqli_query($koneksi, "UPDATE tb_user SET username='$username', password='$pass_hash', level='$level', status='$status' WHERE id_user='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE tb_user SET username='$username', level='$level', status='$status' WHERE id_user='$id'");
    }
    
    header("location:tampil.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3>Edit User</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                <small class="text-muted">Biarkan kosong jika password tetap sama.</small>
            </div>

            <div class="mb-3">
                <label>Level</label>
                <select name="level" class="form-control" required>
                    <option value="admin" <?php if($data['level'] == 'admin') echo 'selected'; ?>>Admin</option>
                    <option value="editor" <?php if($data['level'] == 'editor') echo 'selected'; ?>>Editor</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="aktif" <?php if($data['status'] == 'aktif') echo 'selected'; ?>>Aktif</option>
                    <option value="tidak aktif" <?php if($data['status'] == 'tidak aktif') echo 'selected'; ?>>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="tampil.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>