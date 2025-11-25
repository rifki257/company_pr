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
                    <form action="../../actions/about/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nameschoolInput" class="form-label">nama sekolah</label>
                            <input type="text" name="nameschool" class="form-control" id="nameschoolInput"
                                placeholder="Masukan nama sekolah...." required>
                        </div>
                        <div class="mb-3">
                            <label for="logoschoolInput" class="form-label">logo sekolah</label>
                            <input type="file" name="logoschool" class="form-control" id="logoschoolInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="bannerschoolInput" class="form-label">banner sekolah</label>
                            <input type="file" name="bannerschool" class="form-control" id="bannerschoolInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="taglineschoolInput" class="form-label">tagline sekolah</label>
                            <input type="text" name="taglineschool" class="form-control" id="taglineschoolInput" placeholder="kode tagline asyik..." required>
                        </div>
                        <div class="mb-3">
                            <label for="descriptionschoolInput" class="form-label">keterangan sekolah</label>
                            <textarea name="descriptionschool" class="form-control" id="descriptionschoolInput" placeholder="hihu" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="sinceInput" class="form-label">sejak</label>
                            <input type="date" name="since" class="form-control" id="sinceInput" placeholder="kode tagline asyik..." required>
                        </div>
                        <div class="mb-3">
                            <label for="addressInput" class="form-label">alamat</label>
                            <textarea name="address" class="form-control" id="addressInput" placeholder="alamat" required></textarea>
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