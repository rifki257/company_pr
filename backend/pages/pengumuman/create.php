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
                    <h5 class="text-capitalize">tambah data pengumuman</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/pengumuman/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="ac_imgInput" class="form-label">gambar</label>
                            <input type="file" name="ac_img" class="form-control" id="ac_imgInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="ac_tittleInput" class="form-label">judul</label>
                            <input type="text" name="ac_tittle" class="form-control" id="ac_tittleInput" 
                                placeholder="Masukan judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="LinkInput" class="form-label">judul</label>
                            <input type="text" name="Link" class="form-control" id="LinkInput" 
                                placeholder="Paste link.." required>
                        </div>
                        <div class="mb-3">
                            <label for="ac_descriptionInput" class="form-label">keterangan</label>
                            <textarea name="ac_description" class="form-control" id="ac_descriptionInput" placeholder="keterangan...." required></textarea>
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