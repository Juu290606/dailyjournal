<?php
include "koneksi.php";

$batas = 4;
$hlm = $_POST['hlm'] ?? 1;
$mulai = ($hlm - 1) * $batas;

$query = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC LIMIT $mulai, $batas");
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM gallery"));
$jumlah_halaman = ceil($total / $batas);
?>

<table class="table table-bordered table-striped align-middle">
  <thead class="table-dark text-center">
    <tr>
      <th>No</th>
      <th>Judul</th>
      <th>Deskripsi</th>
      <th>Foto</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    
<?php
$no = $mulai + 1;
while ($row = mysqli_fetch_assoc($query)) :
?>
<tr>
  <td class="text-center"><?= $no++; ?></td>
  <td><?= $row['judul']; ?></td>
  <td><?= nl2br($row['deskripsi']); ?></td>
  <td class="text-center">
    <?php if ($row['foto']) : ?>
      <img src="img/<?= $row['foto']; ?>" width="100">
    <?php else : ?>
      -
    <?php endif; ?>
  </td>
  <td class="text-center">
    <a href="admin.php?page=gallery_edit&id=<?= $row['id']; ?>" 
       class="btn btn-warning btn-sm mb-1">Edit</a>

    <form method="post" style="display:inline" 
          onsubmit="return confirm('Hapus data?')">
      <input type="hidden" name="id" value="<?= $row['id']; ?>">
      <input type="hidden" name="foto" value="<?= $row['foto']; ?>">
      <button name="hapus" class="btn btn-danger btn-sm">Hapus</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<nav>
<ul class="pagination justify-content-center">
<?php for ($i=1; $i<=$jumlah_halaman; $i++) : ?>
  <li class="page-item <?= ($i==$hlm)?'active':'' ?>">
    <a class="page-link halaman" id="<?= $i ?>" href="#"><?= $i ?></a>
  </li>
<?php endfor; ?>
</ul>
</nav>
