<?php
$batas = 4;
$halaman = isset($_GET['hal']) ? (int)$_GET['hal'] : 1;
if ($halaman < 1) $halaman = 1;

$mulai = ($halaman - 1) * $batas;

$data = mysqli_query(
    $conn,
    "SELECT * FROM users ORDER BY id ASC LIMIT $mulai, $batas"
);

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$jumlahHal = ceil($total / $batas);
?>

<a href="admin.php?page=user_tambah" class="btn btn-danger mb-3">
    + Tambah User
</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>No</th>
        <th>Username</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

<?php $no = $mulai + 1; ?>
<?php while ($u = mysqli_fetch_assoc($data)) : ?>
<tr>
    <td><?= $no++ ?></td>

    <!-- USERNAME -->
    <td><?= $u['username'] ?></td>

    <!-- FOTO -->
    <td>
        <?php if (!empty($u['foto'])) : ?>
            <img src="upload_user/<?= $u['foto']; ?>" width="60">
        <?php else : ?>
            <span class="text-muted">No Photo</span>
        <?php endif; ?>
    </td>

    <!-- AKSI -->
    <td>
        <a href="admin.php?page=user_edit&id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="admin.php?page=user_hapus&id=<?= $u['id'] ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Hapus user?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<!-- pagination -->
<?php for ($i = 1; $i <= $jumlahHal; $i++) : ?>
    <a href="admin.php?page=user&hal=<?= $i ?>" class="btn btn-outline-danger btn-sm">
        <?= $i ?>
    </a>
<?php endfor; ?>
