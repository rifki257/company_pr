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
                    <h5 class="text-capitalize">tambah data sekolah</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/contact/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="phoneInput" class="form-label">Nomor Telephone</label>
                            <input type="text" name="phone" class="form-control" id="phoneInput"
                                placeholder="Masukan nama sekolah...." required>
                        </div>
                        <div class="mb-3">
                            <label for="emailInput" class="form-label">Email</label>
                            <input type="text" name="email" class="form-control" id="emailInput"
                                placeholder="Masukan nama sekolah...." required>
                        </div>
                        <div class="mb-3">
                            <label for="addressInput" class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" id="addressInput" placeholder="hihu" required></textarea>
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