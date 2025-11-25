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
                    <h5 class="text-capitalize">edit galeri sekolah</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/galeri/show.php';
                    ?>
                    <form action="../../actions/galeri/update.php?id=<?= $galeri->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/galeri/<?= $galeri->image ?>">
                            <label for="imageInput" class="form-label"></label>
                            <input type="file" name="image" class="form-control" id="imageInput">
                        </div>
                        <div class="mb-3">
                            <label for="descriptionInput" class="form-label">keterangan</label>
                            <textarea name="description" class="form-control" id="descriptionInput"><?= $galeri->description ?></textarea>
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