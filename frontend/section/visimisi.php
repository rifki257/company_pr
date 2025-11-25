<?php
include '../config/connection.php';

$v_missions = "SELECT * FROM v_missions ORDER BY category";
$result = mysqli_query($connect, $v_missions) or die(mysqli_error($connect));
?>

<style>
    #visimisi {
        scroll-margin-top: 80px;
    }

    .about p,
    .about li {
        text-transform: uppercase;
    }

    .zoom-out {
        transition: transform 0.5s ease;
    }

    .zoom-out:hover {
        transform: scale(0.9);
        /* Mengecilkan gambar saat hover */
    }

    .zoom-out:hover {
        transform: scale(0.9) translateY(10px);
        /* Atau: transform: scale(0.9) translateZ(-20px); */
    }
</style>

<!-- About Start -->
<div id="visimisi" class="container-fluid about bg-white">
    <div class="row  ">
        <div class="row g-5">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-content h-100 ms-5">
                    <h1 class="display-4 text-dark">VISI & MISI</h1>
                    <div class="tab-class ">
                        <ul class="nav d-flex mb-2">
                            <li class="nav-item mb-3">
                                <a class="d-flex py-2 mx-3" data-bs-toggle="pill" href="#tab-visi">
                                    <span style="width: 150px;">VISI KAMI</span>
                                </a>
                            </li>
                            <li class="nav-item mb-3">
                                <a class="d-flex py-2 active" data-bs-toggle="pill" href="#tab-misi">
                                    <span style="width: 150px;">MISI KAMI</span>
                                </a>
                            </li>

                        </ul>

                        <div class="tab-content text-dark">
                            <!-- VISI -->
                            <div id="tab-visi" class="tab-pane fade show">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center border-top border-bottom py-4">
                                            <ul>
                                                <?php
                                                mysqli_data_seek($result, 0); // reset pointer lagi
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    if ($row['category'] == 'visi') { ?>
                                                        <li><?= $row['text']; ?></li>
                                                <?php }
                                                } ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="tab-misi" class="tab-pane fade show active">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center border-top border-bottom py-4">
                                            <ul>
                                                <?php
                                                mysqli_data_seek($result, 0); // reset pointer
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    if ($row['category'] == 'misi') { ?>
                                                        <li><?= $row['text']; ?></li>
                                                <?php }
                                                } ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Gambar -->
            <div class="col-xl-4 col-lg-6 col-md-8 mx-auto wow fadeInUp" data-wow-delay="0.2s">
                <div class="about-img">
                    <div class="about-img-inner text-center">
                        <img src="tu/img/logoygbener.png" class="img-fluid zoom-out" style="height: 300px; object-fit: cover;" alt="">
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- About End -->