<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Semua Guru Smkn 3 Banjar</title>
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
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Teko:wght@400;500;600&display=swap"
        rel="stylesheet">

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

// Jika ada pencarian
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($connect, $_GET['search']);
    $teachers = "SELECT * FROM teachers 
                WHERE tc_name LIKE '%$search%'     
                OR tc_major LIKE '%$search%'";
} else {
    $teachers = "SELECT * FROM teachers";
}

$result = mysqli_query($connect, $teachers) or die(mysqli_error($connect));
?>

<body>
    <style>
        .feature-img {
            height: 330px;
        }
    </style>
    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5">
            <h4 class="text-white display-4 mb-2 wow fadeInDown" data-wow-delay="0.1s">SEMUA GURU</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="../index.php#heroo">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="../index.php#blog">Guru</a></li>
                    <li class="breadcrumb-item"><a href="pesan.php">Pesan</a></li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Header End -->

    <!-- Search Form Start -->
    <div class="container py-3">
        <form method="GET" action="" class="d-flex justify-content-end ">
            <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" class="form-control" placeholder="Cari guru (nama / jurusan)..."
                    value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
            </div>
        </form>
    </div>
    <!-- Search Form End -->


    <!-- Features Start -->
    <div class="container-fluid feature bg-white py-5">
        <div class="container py-5">
            <!-- Ubah dari slider ke grid -->
            <div class="row g-4">
                <?php while ($item = $result->fetch_object()): ?>
                    <div class="col-md-3 col-sm-3 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="feature-item text-center">
                            <div class="feature-img">
                                <img src="../../img/guru/<?= $item->tc_photo ?>"
                                    alt="foto guru"
                                    class="profile-image img-fluid rounded shadow-sm"
                                    style="width: 100%; object-fit: cover;">
                            </div>
                            <div class="feature-content p-4" style="height: 150px;">
                                <h4 class="mb-3"><?= $item->tc_name ?></h4>
                                <p class="mb-4"><?= $item->tc_major ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile ?>
            </div>
        </div>
    </div>

    <!-- Features End -->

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
                            <a href="#hero">Beranda</a>
                            <a href="#about">Tentang saya</a>
                            <a href="#visimisi">Visi & Misi</a>
                            <a href="#guru">Guru</a>
                            <a href="index2.php#jurusan">Jurusan</a>
                            <a href="index2.php#organisasi">Organisasi</a>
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