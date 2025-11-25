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
                    <h5 class="text-capitalize">Tambah Data Blog</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/blog/store.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="imgInput" class="form-label">Gambar</label>
                            <input type="file" name="img" class="form-control" id="imgInput" required>
                        </div>
                        <div class="mb-3">
                            <label for="tittleInput" class="form-label">Judul</label>
                            <input type="text" name="tittle" class="form-control" id="tittleInput" placeholder="Masukan judul...." required>
                        </div>
                        <div class="mb-3">
                            <label for="contentInput" class="form-label">Konten</label>
                            <textarea name="content" class="form-control" id="contentInput" placeholder="Masukan konten...." required></textarea>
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
