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
                    <h5 class="text-capitalize">ubah organisasi sekolah</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/organisasi/show.php';
                    ?>
                    <form action="../../actions/organisasi/update.php?id=<?= $organisasi->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" id="nameInput" required value="<?= $organisasi->name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="advisorInput" class="form-label">Pembina</label>
                            <input type="text" name="advisor" class="form-control" id="advisorInput" required value="<?= $organisasi->advisor ?>">
                        </div>
                        <div class="mb-3">
                            <label for="descriptionInput" class="form-label">keterangan</label>
                            <textarea name="description" class="form-control" id="descriptionInput" rows="7"><?= $organisasi->description ?></textarea>
                        </div>
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/organisasi/<?= $organisasi->image ?>">
                            <label for="imageInput" class="form-label"></label>
                            <input type="file" name="image" class="form-control" id="imageInput" >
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