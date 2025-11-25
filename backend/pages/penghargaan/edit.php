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
                    <h5 class="text-capitalize">ubah data penghargaan</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/penghargaan/show.php';
                    ?>
                    <form action="../../actions/penghargaan/update.php?id=<?= $penghargaan->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/penghargaan/<?= $penghargaan->image ?>">
                            <label for="imageInput" class="form-label"></label>
                            <input type="file" name="image" class="form-control" id="imageInput" >
                        </div>
                        <div class="mb-3">
                            <label for="tittleInput" class="form-label">Judul</label>
                            <input type="text" name="tittle" class="form-control" id="tittleInput" required value="<?= $penghargaan->tittle ?>">
                        </div>
                        <div class="mb-3">
                            <label for="winnerInput" class="form-label">Juara</label>
                            <input type="number" name="winner" class="form-control" id="winnerInput" required value="<?= $penghargaan->winner ?>">
                        </div>
                        <div class="mb-3">
                            <label for="descriptionInput" class="form-label">Keterangan</label>
                            <textarea name="description" class="form-control" id="descriptionInput"><?= $penghargaan->description ?></textarea>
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