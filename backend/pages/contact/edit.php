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
                    <h5 class="text-capitalize">ubah data sekolah</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/contact/show.php';
                    ?>
                    <form action="../../actions/contact/update.php?id=<?= $contact->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="phoneInput" class="form-label">Nomor Telephone</label>
                            <input type="text" name="phone" class="form-control" id="phoneInput" placeholder="masukkan nama" required value="<?= $contact->phone ?>">
                        </div>
                        <div class="mb-3">
                            <label for="emailInput" class="form-label">Email</label>
                            <input type="text" name="email" class="form-control" id="emailInput" required value="<?= $contact->email ?>">
                        </div>
                        <div class="mb-3">
                            <label for="addressInput" class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" id="addressInput" rows="7"><?= $contact->address ?></textarea>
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