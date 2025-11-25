<?php
include '../config/connection.php';

$majors = "SELECT * FROM majors";
$result = mysqli_query($connect, $majors) or die(mysqli_error($connect));
?>

<style>
    #jurusan {
        scroll-margin-top: 80px;
    }

    .card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        height: 100%;
    }

    .card img {
        height: 200px;
        object-fit: contain;
    }

    .carousel-item {
        padding: 20px;
    }

    .text-justify {
        text-align: justify !important;
    }
</style>

<body class="bg-white">

    <div id="jurusan" class="container py-5">
        <h1 class="display-4 mb-4 text-dark text-center">JURUSAN</h1>

        <div id="cardSlider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $counter = 0;
                $first = true;

                while ($item = mysqli_fetch_object($result)) {
                    if ($counter % 3 == 0) {
                        if (!$first) {
                            echo '</div></div>'; // tutup row & carousel-item
                        }
                        echo '<div class="carousel-item ' . ($first ? 'active' : '') . '">';
                        echo '<div class="row justify-content-center">';
                        $first = false;
                    }
                ?>
                    <div class="col-md-4 mb-4">
                        <div class="card bg-dark text-white h-100">
                            <img src="../img/jurusan/<?= $item->m_image ?>" alt="gambar jurusan" class="card-img-top mt-3">
                            <div class="card-body ">
                                <h5 class="card-title text-center"><?= $item->m_name ?></h5>
                                <p class="mb-2" style="height: 50px;"><strong>Kepala Jurusan:</strong> <?= $item->head ?></p>
                                <p class="card-text text-justify text-truncate"><?= $item->m_description ?></p>
                            </div>
                        </div>
                    </div>
                <?php
                    $counter++;
                }

                // Tutup elemen terakhir
                if ($counter > 0) {
                    echo '</div></div>';
                }
                ?>
            </div>

            <!-- Tombol Navigasi -->
            <button class="carousel-control-prev" type="button" data-bs-target="#cardSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#cardSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <!-- Tombol Detail -->
        <div class="col-12 text-center mt-3">
            <a href="section1/alljurusan.php" class="btn btn-primary">DETAIL</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const myCarousel = document.querySelector('#cardSlider');
        const carousel = new bootstrap.Carousel(myCarousel, {
            interval: 3000,
            ride: 'carousel'
        });
    </script>
</body>
