<?php
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>


<!-- content -->
<div class="container-fluid" style="margin-top:80px">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5>Tambah Social Media</h5>
        </div>
        <div class="card-body">
          <form action="../../actions/sosmed/store.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="iconInput" class="form-label">Ikon</label>
              <input type="text" name="icon" id="iconInput" class="form-control" placeholder="Masukkan icon social media..." required>
            </div>
            <div class="mb-3">
              <label for="tittleInput" class="form-label">Judul</label>
              <input type="text" name="tittle" id="tittleInput" class="form-control" placeholder="Masukkan tittle social media..." required>
            </div>
            <div class="mb-3">
              <label for="link_urlInput" class="form-label">Link</label>
              <input type="text" name="link_url" id="link_urlInput" class="form-control" placeholder="Masukkan link_url social media..." required>
            </div>

            <button type="submit" class="btn btn-primary mb-5" name="tombol">Simpan</button>
            <a href="./index.php" class="btn btn-secondary mb-5">Kembali</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>