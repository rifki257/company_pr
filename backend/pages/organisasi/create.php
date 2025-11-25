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
                    <h5 class="text-capitalize">tambah data organisasi</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/organisasi/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" id="nameInput" 
                                placeholder="Masukan judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="advisorInput" class="form-label">Pembina</label>
                            <input type="text" name="advisor" class="form-control" id="advisorInput" 
                                placeholder="Masukan judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="descriptionInput" class="form-label">keterangan</label>
                            <textarea name="description" class="form-control" id="descriptionInput" placeholder="hihu" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="imageInput" class="form-label">gambar</label>
                            <input type="file" name="image" class="form-control" id="imageInput" required>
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