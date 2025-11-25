<?php
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>


<!-- content -->
<div class="container-fluid" style="margin-top:80px">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="text-capitalize">tambah data blog</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/blog/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="imgInput" class="form-label">gambar</label>
                            <input type="file" name="img" class="form-control" id="imgInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="nameInput" class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" id="nameInput"
                                placeholder="Masukan judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="statusInput" class="form-label">Status</label>
                            <input type="text" name="status" class="form-control" id="statusInput"
                                placeholder="Masukan konten...." required>
                        </div>
                        <div class="mb-3">
                            <label for="ratingInput" class="form-label">Rating</label>
                            <input type="number" name="rating" class="form-control" id="ratingInput" min="1" max="5" required placeholder="Masukkan rating 1 sampai 5" value="<?= $testimoni->rating ?? '' ?>">
                        </div>

                        <div class="mb-3">
                            <label for="messagesInput" class="form-label">messages</label>
                            <textarea name="messages" class="form-control" id="messagesInput" placeholder="masukan pesan" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success mb-5" name="tombol">Tambah</button>
                        <a href="./index.php" class="btn btn-primary mb-5">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>