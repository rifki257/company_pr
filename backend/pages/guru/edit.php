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
                    <h5 class="text-capitalize">ubah data guru</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/guru/show.php';
                    ?>
                    <form action="../../actions/guru/update.php?id=<?= $guru->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="tc_nameInput" class="form-label">nama</label>
                            <input type="text" name="tc_name" class="form-control" id="tc_nameInput" required value="<?= $guru->tc_name ?>">
                        </div>
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/guru/<?= $guru->tc_photo ?>">
                            <label for="tc_photoInput" class="form-label"></label>
                            <input type="file" name="tc_photo" class="form-control" id="tc_photoInput">
                        </div>
                        <div class="mb-3">
                            <label for="tc_majorInput" class="form-label">mata pelajaran</label>
                            <textarea name="tc_major" class="form-control" id="tc_majorInput"><?= $guru->tc_major ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">category</label>
                            <select class="form-select" aria-label="Default select example" name="category" required value="<?= $guru->category ?>">
                                <option disabled <?= empty($guru->category) ? 'selected' : '' ?>> pilih kategori</option>
                                <option value="L" <?= ($guru->category == 'L') ? 'selected' : '' ?>>L</option>
                                <option value="P" <?= ($guru->category == 'P') ? 'selected' : '' ?>>P</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning mb-5 text-white" name="tombol">Ubah</button>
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