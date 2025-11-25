<?php
include '../config/connection.php';

$galeris = "SELECT * FROM galeris LIMIT 4";
$result = mysqli_query($connect, $galeris) or die(mysqli_error($connect));
?>
<style>
    .team-img {
        max-height: 300px;
        object-fit: cover;
    }

    #galeri {
        scroll-margin-top: 80px;
    }
</style>

<body>
    <div id="galeri" class="container-fluid blog py-5 bg-dark">
        <div class="container py-5">
            <div class="text-center wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 text-white">GALERI</h1>
            </div>
            <!-- Team Start -->
            <div class="container-fluid team py-2">
                <div class="container py-2">
                    <div class="row gy-5 gy-lg-4 gx-4">
                        <?php while ($item = $result->fetch_object()): ?>
                            <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.2s" style="height: 200%;">
                                <div class="team-item">
                                    <div class="team-img" style="height: 150px;">
                                        <img src="../img/galeri/<?= $item->image ?>" alt="foto saya" class="profile-image img-fluid">
                                    </div>
                                    <div class="team-content" style="height: 150px;">
                                        <p class="text-white"><?= $item->description ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile ?>
                        <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
                            <a href="section1/galerii.php" class="btn btn-primary mt-5"> <span>SEMUA GALERI</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->