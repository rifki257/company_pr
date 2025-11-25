<head></head>
<?php
include '../config/connection.php';

$abouts = "SELECT * FROM abouts LIMIT 2, 2";
$result = mysqli_query($connect, $abouts) or die(mysqli_error($connect));

// simpan semua ke array agar bisa di-loop
$data = [];
while ($row = $result->fetch_object()) {
    $data[] = $row;
}

// tetap bisa dipanggil manual kalau mau
$item2 = $data[0] ?? null;
$item3 = $data[1] ?? null;
$item4 = $data[2] ?? null;

// judul tab manual (bisa dari DB kalau mau)
$tab_titles = ["Tentang Sekolah", "Program Keahlian"];
?>
<style>
    #about {
        scroll-margin-top: 80px;
    }

    .tab-pane {
        min-height: 250px;
        /* isi terpendek */
        transition: all 0.3s ease-in-out;
    }

    .interactive-wrapper {
        perspective: 1000px;
        display: inline-block;
    }

    .interactive-image {
        transition: transform 0.2s ease, scale 0.2s ease;
        will-change: transform;
    }
</style>

<!-- About Start -->
<div id="about" class="container-fluid about pt-5 bg-white">
    <div class="container pt-5">
        <div class="row g-5">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-content h-100">
                    <h1 class="display-4 text-dark "><?= $item2->nameschool ?></h1>
                    <h4 class="text-primary pb-2"><?= date('d-m-Y', strtotime($item2->since)) ?></h4>

                    <div class="tab-class pb-4">
                        <!-- Perulangan pertama: NAV -->
                        <ul class="nav d-flex mb-2">
                            <?php foreach ($data as $i => $item): ?>
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 mx-2 <?= $i == 0 ? 'active' : '' ?>" data-bs-toggle="pill" href="#tab-<?= $i + 1 ?>">
                                        <span style="width: 200px;"><?= $tab_titles[$i] ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <!-- Perulangan kedua: ISI TAB -->
                        <div class="tab-content">
                            <?php foreach ($data as $i => $item): ?>
                                <div id="tab-<?= $i + 1 ?>" class="tab-pane fade show p-0 <?= $i == 0 ? 'active' : '' ?>">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-flex align-items-center border-top border-bottom py-4">
                                                <span class="text-white fa-4x me-4"></span>
                                                <p class="mb-0 text-dark"><?= $item->descriptionschool ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                .fade-in-card {
                    opacity: 0;
                    transform: translateY(50px);
                    animation: fadeInUp 1s ease-out forwards;
                    animation-delay: 0.2s;
                }

                @keyframes fadeInUp {
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            </style>

            <div class="col-xl-6 fade-in-card">
                <div class="card shadow-lg" style="margin-top: 80px;">
                    <div class="card-body" style="height: 350px;">
                        <div class="about-img">
                            <div class="about-img-inner d-flex justify-content-center align-items-center ">
                                <div class="interactive-wrapper">
                                    <img src="../img/banner/<?= $item2->bannerschool ?>"
                                        alt="foto saya"
                                        class="interactive-image"
                                        style="height: 317px;"
                                        >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- About End -->
<script>
    const image = document.querySelector('.interactive-image');

    image.addEventListener('mousemove', function(e) {
        const rect = image.getBoundingClientRect();
        const x = e.clientX - rect.left; // posisi x relatif
        const y = e.clientY - rect.top; // posisi y relatif
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;
        const deltaX = (x - centerX) / centerX;
        const deltaY = (y - centerY) / centerY;

        // Gambar akan menjauh dari kursor
        const moveX = -deltaX * 10;
        const moveY = -deltaY * 10;

        image.style.transform = `translate(${moveX}px, ${moveY}px) scale(0.95)`;
    });

    image.addEventListener('mouseleave', function() {
        image.style.transform = 'translate(0, 0) scale(1)';
    });
</script>