<?php
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>
<div class="container-fluid" style="margin-top:80px">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="text-capitalize">ubah visimisi sekolah</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/visimisi/show.php';
                    ?>
                    <form action="../../actions/visimisi/update.php?id=<?= $visimisi->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">category</label>
                            <select class="form-select" aria-label="Default select example" name="category" required value="<?= $visimisi->category ?>">
                                <option disabled <?= empty($visimisi->category) ? 'selected' :''?>> pilih kategori</option>
                                <option value="visi" <?= ($visimisi->category == 'Visi') ? 'selected' :''?>>visi</option>
                                <option value="misi" <?= ($visimisi->category == 'Misi') ? 'selected' :''?>>misi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="textInput" class="form-label">Text</label>
                            <textarea name="text" class="form-control" id="textInput"><?= $visimisi->text ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning text-white mb-5" name="tombol">Ubah</button>
                        <a href="./index.php" class="btn btn-primary mb-5">Kembali</a>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>