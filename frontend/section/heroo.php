<?php
include '../config/connection.php';

$abouts = "SELECT * FROM abouts LIMIT 0, 2";
$result = mysqli_query($connect, $abouts) or die(mysqli_error($connect));

$sosmeds = "SELECT * FROM sosmeds LIMIT 1 OFFSET 2";
$resultsosmed = mysqli_query($connect, $sosmeds) or die(mysqli_error($connect));
$item = $resultsosmed->fetch_object();
//  baris ke-1
$item0 = $result->fetch_object();

//  baris ke-2
$item1 = $result->fetch_object();
?>

<style>
    #hero {
        scroll-margin-top: 80px;
    }
</style>
<!-- Carousel Start -->
<div id="hero" class="header-carousel owl-carousel overflow-hidden bg-dark">
    <div class="header-carousel-item hero-section"> <!-- hero section itu gambar ambil dari css-->
        <div class="hero-bg-half-1"></div> <!-- isi clas juga gambar ambil dari css -->
        <div class="carousel-caption">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7 animated fadeInLeft">
                        <div class="text-sm-center text-md-start">
                            <h4 class="text-primary text-uppercase fw-bold mb-4 shadow-text">Selamat Datang di Website</h4>
                            <style>
                                .shadow-text {
                                    text-shadow: 2px 2px 6px rgba(0, 1, 1, 1);
                                }
                            </style>
                            <h1 class="display-1 text-white "><?= $item0->nameschool ?></h1>
                            <!-- <p class="text-white "><?= $item0->taglineschool ?></p> -->
                                <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                    <a class="btn btn-dark px-4 px-md-5 me-2" href="<?= $item->link_url ?>" target="_blank" <i class="fas fa-play-circle me-2"></i> <span>Lihat Video</span></a>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>