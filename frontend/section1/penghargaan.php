                <!DOCTYPE html>
                <html lang="en">

                <head>
                    <meta charset="utf-8">
                    <title>Penghargaan Smkn 3 Banjar</title>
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


                $teachers = "SELECT * FROM teachers ";
                $result = mysqli_query($connect, $teachers) or die(mysqli_error($connect));
                ?>

                <body>

                    <!-- Header Start -->
                    <div class="container-fluid bg-breadcrumb">
                        <div class="container text-center py-5" style="max-width: 900px;">
                            <h4 class="text-white display-4 mb-2 wow fadeInDown" data-wow-delay="0.1s">SEMUA PENGHARGAAN</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center">
                                    <li class="breadcrumb-item"><a href="../index.php#heroo">Beranda</a></li>
                                    <li class="breadcrumb-item"><a href="../index.php#trainer">Penghargaan</a></li>
                                    <li class="breadcrumb-item"><a href="pesan.php">Pesan</a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <!-- Header End -->
                    <?php
                    include '../../config/connection.php';

                    $achivmens = "SELECT * FROM achivmens";
                    $result = mysqli_query($connect, $achivmens) or die(mysqli_error($connect));
                    ?>
                    <style>
                        #trainer {
                            scroll-margin-top: 125px;
                        }

                        #team-item {
                            height: 500px;
                        }

                        .footer-item a {
                            display: block;
                            margin-bottom: 8px;
                            text-decoration: none;
                        }

                        .footer-item a:hover {
                            text-decoration: underline;
                        }
                    </style>
                    <!-- Team Start -->
                    <div id="trainer" class="container-fluid team py-5 bg-white">
                        <div class="container py-5">
                            <div class="row gy-5 gy-lg-4 gx-4">
                                <?php while ($item = $result->fetch_object()): ?>
                                    <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="team-item">
                                            <a href="../../img/penghargaan/<?= $item->image ?>" target="_blank" class="team-img">
                                                <img src="../../img/penghargaan/<?= $item->image ?>" alt="foto saya" class="profile-image img-fluid" height="400" width="500" style="display:block; margin:0 auto;">
                                            </a>
                                            <div class="team-content" style="height: 250px;">
                                                <h4 class="text-dark"><?= $item->tittle ?></h4>
                                                <p class="mb-0 "><?= $item->description ?></p>

                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile ?>
                            </div>
                        </div>
                    </div>
                    <!-- Team End -->
                    <style>
                        .team-img {
                            max-height: 300px;
                            /* atur sesuai kebutuhan */
                            display: flex;
                            flex-direction: column;
                            justify-content: space-between;
                        }
                    </style>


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
                                            <a href="index2.php#jurusan">Jurusan</a>
                                            <a href="index2.php#organisasi">Organisasi</a>
                                            <a href="#pengumuman">Pengumuman</a>
                                            <a href="#trainer">Penghargaan</a>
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