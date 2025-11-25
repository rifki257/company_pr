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
                        include '../../actions/testimoni/show.php';
                        ?>
                        <form>
                            <div class="mb-3">
                                <h6>img sekolah</h6>
                                <img class="w-25" src="../../../img/testimoni/<?= $testimoni->img ?>" alt="Gambar Profil">
                            </div>
                            <div class="mb-3">
                                <label for="nameInput" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nameInput" value="<?= $testimoni->name ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="statusInput" class="form-label">status</label>
                                <input type="text" class="form-control" id="statusInput" value="<?= $testimoni->status ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="ratingInput" class="form-label">Rating</label>
                                <input type="text" class="form-control" id="ratingInput" value="<?= $testimoni->rating ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="messageInput" class="form-label">Pesan</label>
                                <textarea class="form-control text-capitalize" id="messageInput" rows="7" disabled><?= $testimoni->message ?></textarea>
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