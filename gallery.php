<?php

// ==== PROSES SIMPAN DATA ====
if (isset($_POST['simpan'])) {
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];
  $foto = '';

  // Upload foto jika ada
  if (!empty($_FILES['foto']['name'])) {
    $file_tmp = $_FILES['foto']['tmp_name'];
    $file_name = time() . "_" . basename($_FILES['foto']['name']);
    $target_path = "img/" . $file_name;

    if (move_uploaded_file($file_tmp, $target_path)) {
      $foto = $file_name;
    } else {
      echo "<script>alert('Gagal mengupload foto');</script>";
    }
  }

  // Simpan ke database
  $query = "INSERT INTO gallery (judul, deskripsi, foto) VALUES ('$judul', '$deskripsi', '$foto')";
  $simpan = mysqli_query($conn, $query);

  if ($simpan) {
    echo "<script>alert('Data berhasil disimpan');document.location='admin.php?page=gallery';</script>";
    exit;
  } else {
    echo "<script>alert('Gagal menyimpan data ke database');</script>";
  }
}
?>

<!-- ==================== BAGIAN UTAMA ==================== -->
<div class="mt-4">
  <!-- Tombol Tambah Gallery -->
  <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-lg"></i> Tambah Gallery
  </button>

  <!-- Data Gallery via AJAX -->
  <div class="table-responsive" id="gallery_data">
    <!-- Data gallery dari AJAX akan muncul di sini -->
  </div>
</div>

<!-- ==================== MODAL TAMBAH DATA ==================== -->
<div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Gallery</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" class="form-control" name="judul" placeholder="Masukkan judul foto" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi" placeholder="Masukkan deskripsi"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Foto</label>
            <input type="file" class="form-control" name="foto">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <input type="submit" name="simpan" value="Simpan" class="btn btn-success">
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==================== AJAX UNTUK LOAD DATA ==================== -->
<script>
$(document).ready(function(){
  load_data(1); // Muat data awal

  function load_data(hlm){
    $.ajax({
      url: "gallery_data.php",
      method: "POST",
      data: { hlm: hlm },
      success: function(data){
        $('#gallery_data').html(data);
      },
      error: function(xhr, status, error){
        console.error("Gagal memuat data:", status, error);
        $('#gallery_data').html('<div class="alert alert-danger">Gagal memuat data gallery.</div>');
      }
    });
  }

  // Navigasi pagination
  $(document).on('click', '.halaman', function(){
    var hlm = $(this).attr("id");
    load_data(hlm);
  });
});
</script>
