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
                    <h5 class="text-capitalize">tambah data guru</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/guru/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="tc_nameInput" class="form-label">nama</label>
                            <input type="text" name="tc_name" class="form-control" id="tc_nameInput"
                                placeholder="Masukan judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="tc_photoInput" class="form-label">gambar</label>
                            <input type="file" name="tc_photo" class="form-control" id="tc_photoInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="tc_majorInput" class="form-label">Jurusan</label>
                            <textarea name="tc_major" class="form-control" id="tc_majorInput" placeholder="keterangan...." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">category</label>
                            <select class="form-select" aria-label="Default select example" name="category" required>
                                <option selected>Open this select menu</option>
                                <option value="L">L</option>
                                <option value="P">P</option>
                            </select>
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