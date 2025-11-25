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
                    <h5 class="text-capitalize">ubah pengumuman</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/pengumuman/show.php';
                    ?>
                    <form action="../../actions/pengumuman/update.php?id=<?= $pengumuman->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/pengumuman/<?= $pengumuman->ac_img ?>">
                            <label for="ac_imgInput" class="form-label"></label>
                            <input type="file" name="ac_img" class="form-control" id="ac_imgInput" >
                        </div>
                        <div class="mb-3">
                            <label for="ac_tittleInput" class="form-label">judul</label>
                            <input type="text" name="ac_tittle" class="form-control" id="ac_tittleInput" required value="<?= $pengumuman->ac_tittle ?>">
                        </div>
                        <div class="mb-3">
                            <label for="linkInput" class="form-label">Link</label>
                            <input type="text" name="link" class="form-control" id="linkInput" placeholder="Paste link disini" required value="<?= $pengumuman->link ?>">
                        </div>
                        <div class="mb-3">
                            <label for="ac_descriptionInput" class="form-label">keterangan</label>
                            <textarea name="ac_description" class="form-control" id="ac_descriptionInput"><?= $pengumuman->ac_description ?></textarea>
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