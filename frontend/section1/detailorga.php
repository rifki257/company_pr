<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Detail Organisasi Smkn 3 Banjar</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link
        rel="icon"
        href="../tu/img/logoygbener.png"
        type="image/x-icon" />
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Teko:wght@300..700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="../tu/lib/animate/animate.min.css" />
    <link href="../tu/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="../tu/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="../tu/css/style.css" rel="stylesheet">
</head>

<body>
    <?php
    include '../../config/connection.php';
    $sosmeds = "SELECT * FROM sosmeds LIMIT 2";
    $resultsosmed = mysqli_query($connect, $sosmeds) or die(mysqli_error($connect));

    $galeris = "SELECT * FROM galeris LIMIT 8";
    $resultgaleris = mysqli_query($connect, $galeris) or die(mysqli_error($connect));

    $abouts = "SELECT * FROM abouts LIMIT 3, 1";
    $resultabout = mysqli_query($connect, $abouts) or die(mysqli_error($connect));
    $itemabout = $resultabout->fetch_object();

    $contacts = "SELECT * FROM contacts";
    $resultcontacts = mysqli_query($connect, $contacts) or die(mysqli_error($connect));
    $itemcontacts = $resultcontacts->fetch_object();


    $organisasis = "SELECT * FROM organisasis";
    $result = mysqli_query($connect, $organisasis) or die(mysqli_error($connect));
    ?>
    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-2 wow fadeInDown" data-wow-delay="0.1s">ORGANISASI</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="../index.php#heroo">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="../index.php#organisasi">Organisasi</a></li>
                    <li class="breadcrumb-item"><a href="pesan.php">Pesan</a></li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Header End -->

    <!-- Blog Start -->
    <div class="container py-5">
        <div class="row">
            <?php while ($item = $result->fetch_object()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body bg-dark">
                            <div class="blog-item wow fadeInUp" data-wow-delay="0.2s" style="height: 600px;">
                                <div class="blog-img p-4 pb-0">
                                    <div>
                                        <img src="../../img/organisasi/<?= $item->image ?>" alt="foto saya" class="profile-image img-fluid d-block mx-auto" style="max-height: 200px;">
                                    </div>
                                </div>
                                <div class="blog-content p-4 bg-white">
                                    <div class="blog-comment d-flex justify-content-between py-2 px-3 mb-4 bg-dark">
                                        <div class="small"><span class="fa fa-user text-primary me-2"></span> Advisor</div>
                                        <div class="small"><span class="text-primary me-2"></span><?= $item->advisor ?></div>
                                    </div>
                                    <div class="mb-3" style="height: 250px;">
                                        <p class="h4 d-inline-block mb-3 text-dark"><?= $item->name ?></p>
                                        <p class="mb-3"><?= $item->description ?></p>
                                    </div>
                                    <!-- <div class="col-md-8 ms-auto">
                                        <div class="tombol bg-dark">
                                            <a href="kosong.php" class="btn-daftar">Form Pendaftaran</a>
                                        </div>
                                    </div> -->
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile ?>
        </div>
    </div>

    <!-- Blog End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container my-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-light mb-4"><i class="text-primary me-2"></i><?= $itemabout->nameschool ?></h4>
                        <p class="mb-0 text-light"><?= $itemabout->descriptionschool ?></p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-light mb-4"> Kontak</h4>
                        <div class="row g-2">
                            <div class="col-12">
                                <div class="d-flex">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <div>
                                        <h5 class="text-light mb-2">Alamat</h5>
                                        <p class="mb-0 text-light"><?= $itemcontacts->address ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex">
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <div>
                                        <h5 class="text-light mb-2">Email</h5>
                                        <p class="mb-0 text-light"><?= $itemcontacts->email ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex">
                                    <i class="fa fa-phone-alt text-primary me-2"></i>
                                    <div>
                                        <h5 class="text-light mb-2">No Telphone</h5>
                                        <p class="mb-0 text-light"><?= $itemcontacts->phone ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <style>
                    .quick-links {
                        display: grid;
                        grid-template-columns: repeat(2, 1fr);
                        gap: 8px 20px;
                    }

                    .quick-links a {
                        color: #ccc;
                        text-decoration: underline;
                        text-decoration-thickness: 1px;
                        text-underline-offset: 3px;
                    }
                </style>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-light mb-4">Tautan Cepat</h4>
                        <div class="quick-links">
                            <a href="index.php#hero">Beranda</a>
                            <a href="index.php#about">Tentang saya</a>
                            <a href="index.php#visimisi">Visi & Misi</a>
                            <a href="index.php#guru">Guru</a>
                            <a href="#jurusan">Jurusan</a>
                            <a href="#organisasi">Organisasi</a>
                            <a href="index3.php#pengumuman">Pengumuman</a>
                            <a href="index3.php#trainer">Penghargaan</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="social-icons d-flex justify-content-start mb-3">
                        <?php while ($itemsosmed = $resultsosmed->fetch_object()): ?>
                            <a class="btn btn-primary btn-md-square me-3" href="<?= $itemsosmed->link_url ?>" target="_blank">
                                <i class="<?= $itemsosmed->icon ?>"></i>
                            </a>
                        <?php endwhile ?>
                    </div>
                    <div class="footer-item">
                        <h4 class="text-light mb-2 mt-4">Galeri</h4>
                        <div class="row g-2">
                            <?php while ($item = $resultgaleris->fetch_object()): ?>
                                <div class="col-3">
                                    <div class="footer-item-img">
                                        <img src="../../img/galeri/<?= $item->image ?>" alt="foto saya" class="profile-image img-fluid" style="height: 50px;">
                                    </div>
                                </div>
                            <?php endwhile ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Back to Top -->
    <div class="back-to-top">
        <a href="#" class="btn"><i class="fa fa-arrow-up"></i></a>
    </div>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../tu/lib/wow/wow.min.js"></script>
    <script src="../tu/lib/easing/easing.min.js"></script>
    <script src="../tu/lib/waypoints/waypoints.min.js"></script>
    <script src="../tu/lib/owlcarousel/owl.carousel.min.js"></script>


    <!-- Template Javascript -->
    <script src="../tu/js/main.js"></script>
</body>

</html>