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
                    <h5 class="text-capitalize">tambah data jurusan</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/jurusan/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="m_nameInput" class="form-label">nama</label>
                            <input type="text" name="m_name" class="form-control" id="m_nameInput" 
                                placeholder="Masukan judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="m_imageInput" class="form-label">gambar</label>
                            <input type="file" name="m_image" class="form-control" id="m_imageInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="m_descriptionInput" class="form-label">keterangan</label>
                            <textarea name="m_description" class="form-control" id="m_descriptionInput" placeholder="keterangan...." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="headInput" class="form-label">kepala jurusan</label>
                            <input type="text" name="head" class="form-control" id="headInput" 
                                placeholder="Masukan judul...." required>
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