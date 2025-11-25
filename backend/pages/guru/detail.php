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
                        include '../../actions/guru/show.php';
                        ?>
                        <form>
                            <div class="mb-3">
                                <h6>Gambar</h6>
                                <img class="w-25" src="../../../img/guru/<?= $guru->tc_photo ?>" alt="Gambar Profil">
                            </div>
                            <div class="mb-3 ">
                                <label for="tc_nameInput" class="form-label ">Nama</label>
                                <input type="text" class="form-control text-capitalize" id="tc_nameInput" value="<?= $guru->tc_name ?>" disabled>
                            </div>
                            <div class="mb-3 ">
                                <label for="tc_majorInput" class="form-label ">Jurusan</label>
                                <input type="text" class="form-control text-capitalize" id="tc_majorInput" value="<?= $guru->tc_major ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="categoryInput" class="form-label">Kategori</label>
                                <input type="text" class="form-control text-capitalize" id="categoryInput" value="<?= $guru->category ?>" disabled>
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