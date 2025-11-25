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
                        include '../../actions/organisasi/show.php';
                        ?>
                        <form>
                            <div class="mb-3">
                                <h6>Gambar</h6>
                                <img class="w-25" src="../../../img/organisasi/<?= $organisasi->image ?>" alt="Gambar Profil">
                            </div>
                            <div class="mb-3 ">
                                <label for="nameInput" class="form-label ">Nama</label>
                                <input type="text" class="form-control text-capitalize" id="nameInput" value="<?= $organisasi->name ?>" disabled>
                            </div>
                            <div class="mb-3 ">
                                <label for="advisorInput" class="form-label ">Pembina</label>
                                <input type="text" class="form-control text-capitalize" id="advisorInput" value="<?= $organisasi->advisor ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="descriptionInput" class="form-label">Keterangan</label>
                                <textarea class="form-control text-capitalize" id="descriptionInput" rows="7" disabled><?= $organisasi->description ?></textarea>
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