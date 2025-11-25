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
                        include '../../actions/pengumuman/show.php';
                        ?>
                        <form>
                            <div class="mb-3">
                                <h6>Gambar</h6>
                                <img class="w-25" src="../../../img/pengumuman/<?= $pengumuman->ac_img ?>" alt="Gambar Profil">
                            </div>
                            <div class="mb-3 ">
                                <label for="ac_tittleInput" class="form-label ">Judul</label>
                                <input type="text" class="form-control text-capitalize" id="ac_tittleInput" value="<?= $pengumuman->ac_tittle ?>" disabled>
                            </div>
                            <div class="mb-3 ">
                                <label for="linkInput" class="form-label ">Link</label>
                                <input type="text" class="form-control text-capitalize" id="linkInput" value="<?= $pengumuman->link ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="ac_descriptionInput" class="form-label">Keterangan</label>
                                <textarea class="form-control text-capitalize" id="ac_descriptionInput" rows="7" disabled><?= $pengumuman->ac_description ?></textarea>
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