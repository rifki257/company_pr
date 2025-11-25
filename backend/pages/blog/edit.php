<?php 
include '../../partials/heade.php'; 
include '../../partials/sidebar.php'; 
include '../../partials/navbar.php'; 
include '../../actions/blog/show.php'; // variabel $blog dari show.php
?>

<div class="container-fluid" style="margin-top:80px">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="text-capitalize">Ubah Blog Sekolah</h5>
                </div>
                <div class="card-body text-capitalize">
                    <form action="../../actions/blog/update.php?id=<?= $blog->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <img class="w-25" src="../../../img/blog/<?= $blog->img ?>" alt="Gambar Blog">
                            <input type="file" name="img" class="form-control mt-2" id="imgInput">
                        </div>
                        <div class="mb-3">
                            <label for="tittleInput" class="form-label">Judul</label>
                            <input type="text" name="tittle" class="form-control" id="tittleInput" required value="<?= $blog->tittle ?>">
                        </div>
                        <div class="mb-3">
                            <label for="contentInput" class="form-label">Konten</label>
                            <textarea name="content" class="form-control" id="contentInput" required><?= $blog->content ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning text-white mb-5" name="tombol">Ubah</button>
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
