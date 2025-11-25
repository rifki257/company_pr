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
                        include '../../actions/about/show.php';
                        ?>
                        <form>
                            <div class="mb-3 ">
                                <label for="nameschoolInput" class="form-label ">nama sekolah</label>
                                <input type="text" class="form-control text-capitalize" id="nameschoolInput" value="<?= $about->nameschool ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <h6>logo sekolah</h6>
                                <img class="w-25" src="../../../img/logo/<?= $about->logoschool ?>" alt="Gambar Profil">
                            </div>
                            <div class="mb-3">
                                <h6>banner sekolah</h6>
                                <img class="w-25" src="../../../img/banner/<?= $about->bannerschool ?>" alt="Gambar Profil">
                            </div>
                            <div class="mb-3">
                                <label for="taglineschoolInput" class="form-label">tagline sekolah</label>
                                <input type="text" class="form-control" id="taglineschoolInput" value="<?= $about->taglineschool ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="descriptionschoolInput" class="form-label">keterangan sekolah</label>
                                <textarea class="form-control text-capitalize" id="descriptionschoolInput" rows="7" disabled><?= $about->descriptionschool ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="sinceInput" class="form-label">sejak</label>
                                <input type="date" class="form-control" id="sinceInput" value="<?= $about->since ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="addressInput" class="form-label ">alamat</label>
                                <textarea class="form-control " id="addressInput" rows="5" disabled><?= $about->address ?></textarea>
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