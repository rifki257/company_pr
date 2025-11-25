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
                    <h5 class="text-capitalize">ubah data kepala sekolah</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/kpl_sekolah/show.php';
                    ?>
                    <form action="../../actions/kpl_sekolah/update.php?id=<?= $kpl_sekolah->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="hm_nameInput" class="form-label">nama</label>
                            <input type="text" name="hm_name" class="form-control" id="hm_nameInput" required value="<?= $kpl_sekolah->hm_name ?>">
                        </div>
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/kpl_sekolah/<?= $kpl_sekolah->hm_photo ?>">
                            <label for="hm_photoInput" class="form-label"></label>
                            <input type="file" name="hm_photo" class="form-control" id="hm_photoInput" >
                        </div>
                        <div class="mb-3">
                            <label for="hm_descriptionInput" class="form-label">keterangan</label>
                            <textarea name="hm_description" class="form-control" rows="10" id="hm_descriptionInput"><?= $kpl_sekolah->hm_description ?></textarea>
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