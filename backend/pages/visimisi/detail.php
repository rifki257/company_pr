<?php
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>
<div class="container-fluid" style="margin-top:80px">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="text-capitalize">detail data sekolah</h5>
                    </div>
                    <div class="card-body text-capitalize">
                        <?php
                        include '../../actions/visimisi/show.php';
                        ?>
                        <form>
                            <div class="mb-3 ">
                                <label for="categoryInput" class="form-label ">Kategori</label>
                                <input type="text" class="form-control text-capitalize" id="categoryInput" value="<?= $visimisi->category ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="textInput" class="form-label">Isi</label>
                                <textarea class="form-control text-capitalize" id="textInput" rows="7" disabled><?= $visimisi->text ?></textarea>
                            </div>
                            <a href="./index.php" class="btn btn-primary mb-5">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>