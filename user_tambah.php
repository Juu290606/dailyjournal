<?php
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    if ($foto != "") {
        move_uploaded_file($tmp, "upload_user/" . $foto);


    }

    mysqli_query($conn, "INSERT INTO users VALUES (
        NULL, '$username', '$password', '$foto', NOW()
    )");

    header("Location: admin.php?page=user");
}
?>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Foto</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <button name="simpan" class="btn btn-danger">Simpan</button>
</form>
