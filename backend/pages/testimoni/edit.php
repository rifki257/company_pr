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
                    <h5 class="text-capitalize">ubah testimoni</h5>
                </div>
                <div class="card-body text-capitalize">
                    <?php
                    include '../../actions/testimoni/show.php';
                    ?>
                    <form action="../../actions/testimoni/update.php?id=<?= $testimoni->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/testimoni/<?= $testimoni->img ?>">
                            <label for="imgInput" class="form-label"></label>
                            <input type="file" name="img" class="form-control" id="imgInput">
                        </div>
                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" id="nameInput" required value="<?= $testimoni->name ?>">
                        </div>
                        <div class="mb-3">
                            <label for="statusInput" class="form-label">Status</label>
                            <input type="text" name="status" class="form-control" id="statusInput" required value="<?= $testimoni->status ?>">
                        </div>
                        <div class="mb-3">
                            <label for="ratingInput" class="form-label">Rating</label>
                            <input type="number" name="rating" class="form-control" id="ratingInput" min="1" max="5" required value="<?= $testimoni->rating ?>">
                        </div>
                        <div class="mb-3">
                            <label for="messageInput" class="form-label">Pesan</label>
                            <textarea name="message" class="form-control" id="messageInput" placeholder="Masukkan pesan" required><?= $testimoni->message ?></textarea>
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