<?php
include '../config/connection.php';

$ancements = "SELECT * FROM ancements LIMIT 3 ";
$result = mysqli_query($connect, $ancements) or die(mysqli_error($connect));
?>
<style>
    .blog-img {
        height: 300px;
        object-fit: cover;
        border-radius: 10px;
    }

    #pengumuman {
        scroll-margin-top: 80px;
    }
</style>
<div id="pengumuman" class="container-fluid blog py-5 bg-white">
    <div class="container py-5">
        <div class="text-center wow fadeInUp" data-wow-delay="0.2s">
            <h1 class="display-4  text-dark">PENGUMUMAN</h1>
        </div>
        <div class="container-fluid blog">
            <div class="container py-5">
                <div class="row">
                    <?php while ($item = $result->fetch_object()): ?>
                        <div class="col-md-4 mb-4">
                            <div class="blog-item wow fadeInUp h-100" data-wow-delay="0.2s" style="height: 600px;">
                                <div class="blog-img p-4 pb-0 text-center">
                                    <div href="#">
                                        <img src="../img/pengumuman/<?= $item->ac_img ?>" alt="foto saya" class="profile-image img-fluid" style="height: 300px; object-fit: cover; border-radius: 10px;">
                                    </div>
                                </div>
                                <div class="blog-content p-4 bg-dark" style="height: 30vh;">
                                    <p href="#" class="h4 d-inline-block mb-3 text-white"><?= $item->ac_tittle ?></p>
                                    <p class="mb-3 text-white"><?= $item->ac_description ?></p>
                                    <!-- <a href="#" class="btn btn-dark py-2 px-4 ms-2">
                                <span class="me-2">Read More</span>
                                <i class="fa fa-arrow-right"></i>
                            </a> -->
                                </div>
                            </div>
                        </div>
                    <?php endwhile ?>
                    <div style="text-align:center;">
                        <a class="btn btn-primary mt-4" href="section1/pengumumandetail.php"><span>Selengkapnya</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>