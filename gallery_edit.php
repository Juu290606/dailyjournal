<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM gallery WHERE id='$id'")
);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $foto_lama = $_POST['foto_lama'];

    $foto = $foto_lama;

    // jika upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        // hapus foto lama
        if ($foto_lama != "" && file_exists("img/".$foto_lama)) {
            unlink("img/".$foto_lama);
        }

        $foto_baru = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/".$foto_baru);
        $foto = $foto_baru;
    }

    mysqli_query($conn, "UPDATE gallery SET
        judul='$judul',
        deskripsi='$deskripsi',
        foto='$foto'
        WHERE id='$id'
    ");

    echo "<script>
        alert('Data berhasil diupdate');
        document.location='admin.php?page=gallery';
    </script>";
}
?>

<h4 class="mb-3">Edit Gallery</h4>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="foto_lama" value="<?= $data['foto']; ?>">

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul"
               value="<?= $data['judul']; ?>"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control"><?= $data['deskripsi']; ?></textarea>
    </div>

    <div class="mb-3">
        <label>Foto Lama</label><br>
        <?php if ($data['foto']) : ?>
            <img src="img/<?= $data['foto']; ?>" width="150">
        <?php else : ?>
            <span class="text-muted">Tidak ada foto</span>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Ganti Foto</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <button name="update" class="btn btn-success">Update</button>
    <a href="admin.php?page=gallery" class="btn btn-secondary">Batal</a>
</form>
