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
                    <h5 class="text-capitalize">tambah data visimisi</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/visimisi/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">category</label>
                            <select class="form-select" aria-label="Default select example" name="category" required>
                                <option selected>Open this select menu</option>
                                <option value="visi">Visi</option>
                                <option value="misi">Misi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="textInput" class="form-label">text</label>
                            <textarea name="text" class="form-control" id="textInput" placeholder="Isi visi atau misi di sini" required></textarea>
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