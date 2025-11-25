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
                        include '../../actions/pesan/show.php';
                        ?>
                        <form>
                            <div class="mb-3 ">
                                <label for="nameInput" class="form-label ">Nama</label>
                                <input type="text" class="form-control text-capitalize" id="nameInput" value="<?= $pesan->name ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="emailInput" class="form-label">Email</label>
                                <input type="text" class="form-control" id="emailInput" value="<?= $pesan->email ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="phoneInput" class="form-label">No Telphone</label>
                                <input type="text" class="form-control" id="phoneInput" value="<?= $pesan->phone ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="subjectInput" class="form-label">Subjek</label>
                                <input type="text" class="form-control" id="subjectInput" value="<?= $pesan->subject ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="messageInput" class="form-label ">Pesan</label>
                                <textarea class="form-control " id="messageInput" rows="5" disabled><?= $pesan->message ?></textarea>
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