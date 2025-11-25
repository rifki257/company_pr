<?php
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="text-capitalize">Ubah Data About</h5>
            </div>
            <div class="card-body text-capitalize">
                <?php
                include '../../actions/about/show.php';
                ?>
                <form action="../../actions/about/update.php?id=<?= $about->id ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nameschoolInput" class="form-label">Nama</label>
                        <input type="text" name="nameschool" class="form-control" id="nameschoolInput" placeholder="masukkan nama" required value="<?= $about->nameschool ?>">
                    </div>
                    <div class="mb-3">
                        <img class="w-25" src="../../../img/logo/<?= $about->logoschool ?>">
                        <label for="logoschoolInput" class="form-label"></label>
                        <input type="file" name="logoschool" class="form-control" id="logoschoolInput">
                    </div>
                    <div class="mb-3">
                        <img class="w-25" src="../../../img/banner/<?= $about->bannerschool ?>">
                        <label for="bannerschoolInput" class="form-label"></label>
                        <input type="file" name="bannerschool" class="form-control" id="bannerschoolInput">
                    </div>
                    <div class="mb-3">
                        <label for="taglineschoolInput" class="form-label">Tagline</label>
                        <input type="text" name="taglineschool" class="form-control" id="taglineschoolInput" required value="<?= $about->taglineschool ?>">
                    </div>
                    <div class="mb-3">
                        <label for="sinceInput" class="form-label">Sejak</label>
                        <input type="since" name="since" class="form-control" id="sinceInput" required value="<?= $about->since ?>">
                    </div>
                    <div class="mb-3">
                        <label for="addressInput" class="form-label">Alamat</label>
                        <textarea name="address" id="addressInput" class="form-control" placeholder="masukkan alamat" rows="5"><?= $about->address ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="descriptionschoolInput" class="form-label">Keterangan</label>
                        <textarea name="descriptionschool" id="descriptionschoolInput" class="form-control" placeholder="masukkan alamat" rows="10"><?= $about->descriptionschool ?></textarea>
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