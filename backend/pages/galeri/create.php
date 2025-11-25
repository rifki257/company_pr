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
                    <h5 class="text-capitalize">tambah galeri</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/galeri/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="imageInput" class="form-label">gambar</label>
                            <input type="file" name="image" class="form-control" id="imageInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="descriptionInput" class="form-label">keterangan</label>
                            <textarea name="description" class="form-control" id="descriptionInput" placeholder="keterangan...." required></textarea>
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