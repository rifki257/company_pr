<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <title>Kontak & Pesan</title>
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
    $result = mysqli_query($connect, $contacts) or die(mysqli_error($connect));
    $item = $result->fetch_object();
    ?>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center bg-primary">
                    <div class="input-group w-75 mx-auto d-flex">
                        <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                        <span id="search-icon-1" class="btn bg-white border nput-group-text p-3"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb position-relative">
        <button type="button" class="btn btn-dark position-absolute" style="top: 20px; left: 20px; z-index: 1000;">
            <a href="../index.php#heroo" class="text-white">Kembali</a>
        </button>
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">PESAN & KONTAK</h4>
        </div>
    </div>
    <!-- Header End -->

    <!-- Contact Start -->
    <div class="container-fluid contact py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="mb-4">
                        <h4 class="text-primary">KONTAK</h4>
                        <h1 class="display-4 mb-4">Kontak smkn3 banjar</h1>
                        <div class="row g-4">

                            <div class="col-lg-6">
                                <div class="bg-white d-flex">
                                    <i class="fas fa-envelope fa-2x text-primary me-2"></i>
                                    <div>
                                        <h4>Email</h4>
                                        <p class="mb-0">
                                            <?= $item->email ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="bg-white d-flex">
                                    <i class="fa fa-phone-alt fa-2x text-primary me-2"></i>
                                    <div>
                                        <h4>No Telphone</h4>
                                        <p class="mb-0">
                                            <?= $item->phone ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="bg-white d-flex">
                                    <i class="fas fa-map-marker-alt fa-2x text-primary me-2"></i>
                                    <div>
                                        <h4>Alamat</h4>
                                        <p class="mb-0"> <?= $item->address ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="d-flex ms-2 mb-5">
                        <a class="btn btn-dark py-2 px-3 px-sm-4 mx-2" href="#"> <span>Youtube</span> <i class="fas fa-chevron-circle-right"></i></a>
                        <a class="btn btn-dark py-2 px-3 px-sm-4 ms-2" href="#"> <span>Instagram</span> <i class="fas fa-chevron-circle-right"></i></a>
                    </div> -->
                    <div>
                        <div class="row g-0">
                            <div class="col-12">
                                <div class="h-100 overflow-hidden">
                                    <iframe class="w-100" style="height: 400px;" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15828.082193454602!2d108.63525279360829!3d-7.3515885999999995!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f7d197699ecd7%3A0x420255777005d790!2sSMK%20Negeri%203%20Banjar!5e0!3m2!1sid!2sid!4v1756280495610!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.4s">
                    <div class="form-section bg-dark p-5 h-100">
                        <h1 class="display-4 text-white mb-4">Pesan Untuk Kami</h1>
                        <form action="../create/pesan/kirim_pesan.php" method="post">
                            <div class="row g-4">
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating form-section-col">
                                        <input type="text" class="form-control border-0" name="name" id="name" placeholder="Your Name">
                                        <label for="name">Nama</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating form-section-col">
                                        <input type="number" class="form-control border-0" name="phone" id="phone" placeholder="Phone">
                                        <label for="phone">No telphone</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 ">
                                    <div class="form-floating form-section-col">
                                        <input type="email" class="form-control border-0" name="email" id="email" placeholder="Your Email">
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating form-section-col">
                                        <input type="text" class="form-control border-0" name="subject" id="subject" placeholder="Subject">
                                        <label for="subject">Subjek</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control border-0" placeholder="Leave a message here" name="message" id="message" style="height: 160px;"></textarea>
                                        <label for="message">Pesan</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-section-col">
                                        <button class="btn-primary w-100 py-3 px-5">Kirim</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Contact End -->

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
                                        <p class="mb-0 text-light"><?= $item->address ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex">
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <div>
                                        <h5 class="text-light mb-2">Email</h5>
                                        <p class="mb-0 text-light"><?= $item->email ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex">
                                    <i class="fa fa-phone-alt text-primary me-2"></i>
                                    <div>
                                        <h5 class="text-light mb-2">No Telphone</h5>
                                        <p class="mb-0 text-light"><?= $item->phone ?></p>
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
                            <a href="../index.php#heroo">Home</a>
                            <a href="../index.php#about">About us</a>
                            <a href="../index.php#visimisi">Visi & Misi</a>
                            <a href="../index.php#blog">Guru</a>
                            <a href="../index2.php#jurusan">Jurusan</a>
                            <a href="../index2.php#organisasi">Organisasi</a>
                            <a href="../index3.php#pengumuman">Pengumuman</a>
                            <a href="../index3.php#trainer">Penghargaan</a>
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