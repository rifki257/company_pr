            <?php
            include '../config/connection.php';

            $sosmeds = "SELECT * FROM sosmeds LIMIT 2";
            $result = mysqli_query($connect, $sosmeds) or die(mysqli_error($connect));

            $galeris = "SELECT * FROM galeris LIMIT 8";
            $resultgaleris = mysqli_query($connect, $galeris) or die(mysqli_error($connect));

            $abouts = "SELECT * FROM abouts LIMIT 3, 1";
            $resultabout = mysqli_query($connect, $abouts) or die(mysqli_error($connect));
            $itemabout = $resultabout->fetch_object();

            $contacts = "SELECT * FROM contacts";
            $resultcontacts = mysqli_query($connect, $contacts) or die(mysqli_error($connect));
            $itemcontacts = $resultcontacts->fetch_object();
            ?>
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
                                <?php while ($item = $result->fetch_object()): ?>
                                    <a class="btn btn-primary btn-md-square me-3" href="<?= $item->link_url ?>" target="_blank">
                                        <i class="<?= $item->icon ?>"></i>
                                    </a>
                                <?php endwhile ?>
                            </div>
                            <div class="footer-item">
                                <h4 class="text-light mb-2 mt-4">Galeri</h4>
                                <div class="row g-2">
                                    <?php while ($item = $resultgaleris->fetch_object()): ?>
                                        <div class="col-3">
                                            <div class="footer-item-img">
                                                <img src="../img/galeri/<?= $item->image ?>" alt="foto saya" class="profile-image img-fluid" style="height: 50px;">
                                            </div>
                                        </div>
                                    <?php endwhile ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php while ($item = $result->fetch_object()): ?>
                        <a class="btn btn-primary btn-md-square me-3" href="<?= $item->link_url ?>" target="_blank"><i class="<?= $item->icon ?>"></i></a>
                    <?php endwhile ?>
                </div>
            </div>