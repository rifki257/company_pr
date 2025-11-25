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
                    <h5 class="text-capitalize">ubah data jurusan</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/jurusan/show.php';
                    ?>
                    <form action="../../actions/jurusan/update.php?id=<?= $jurusan->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="m_nameInput" class="form-label">nama</label>
                            <input type="text" name="m_name" class="form-control" id="m_nameInput" required value="<?= $jurusan->m_name ?>">
                        </div>
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/jurusan/<?= $jurusan->m_image ?>">
                            <label for="m_imageInput" class="form-label"></label>
                            <input type="file" name="m_image" class="form-control" id="m_imageInput" >
                        </div>
                        <div class="mb-3">
                            <label for="m_descriptionInput" class="form-label">keterangan</label>
                            <textarea name="m_description" class="form-control" id="m_descriptionInput"><?= $jurusan->m_description ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="headInput" class="form-label">kepala jurusan</label>
                            <input type="text" name="head" class="form-control" id="headInput" required value="<?= $jurusan->head ?>">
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