<?php
include '../config/connection.php';
$blogs = "SELECT * FROM blogs LIMIT 3";
$result = mysqli_query($connect, $blogs) or die(mysqli_error($connect));
?>
<style>
    #berita {
        scroll-margin-top: 80px;
    }
</style>
<div id="berita" class="container-fluid py-5 bg-white">
    <h1 class="mb-4 text-center text-dark">BERITA</h1>
    <div class="row g-4">
        <!-- Card 1 -->
        <?php while ($item = $result->fetch_object()): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm mx-5">
                    <img src="../img/blog/<?= $item->img ?>" class="card-img-top" alt="judul blog 1">
                    <div class="card-body bg-dark">
                        <h5 class="card-title text-white"><?= $item->tittle ?></h5>
                        <p class="text-white"><?= date('Y-m-d', strtotime($item->created_at)) ?></p>
                        <p class="card-text">
                        </p>
                        <div class="d-flex justify-content-center ">
                            <button type="button" class="btn btn-primary"
                                data-bs-container="body"
                                data-bs-toggle="popover"
                                data-bs-placement="top"
                                data-bs-content="<?= $item->content ?>">
                                <span class="text-dark">Keterangan</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile ?>
        <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
            <a href="section1/beritaa.php" class="btn btn-primary mt-5"> <span>SEMUA BERITA</span></a>
        </div>
    </div>
</div>