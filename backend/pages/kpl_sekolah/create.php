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
                    <h5 class="text-capitalize">tambah data kepala sekolah</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/kpl_sekolah/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="hm_nameInput" class="form-label">nama</label>
                            <input type="text" name="hm_name" class="form-control" id="hm_nameInput" 
                                placeholder="Masukan judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="hm_photoInput" class="form-label">gambar</label>
                            <input type="file" name="hm_photo" class="form-control" id="hm_photoInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="hm_descriptionInput" class="form-label">keterangan</label>
                            <textarea name="hm_description" class="form-control" id="hm_descriptionInput" placeholder="keterangan...." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success mb-5" name="tombol">Tambah</button>
                        <a href="./index.php" class="btn btn-primary mb-5">Kembali</a>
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