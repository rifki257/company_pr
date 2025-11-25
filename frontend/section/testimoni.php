                <?php
                include '../config/connection.php';

                $testimonis = "SELECT * FROM testimonis";
                $result = mysqli_query($connect, $testimonis) or die(mysqli_error($connect));
                ?>

                <style>
                    #testimoni {
                        scroll-margin-top: 80px;

                    }
                </style>
                <!-- Testimonial Start -->
                <div id="testimoni" class="container-fluid bg-white py-5"> <!-- style yg bikin ganjel testimoni dan footer -->
                    <div class="container py-5">
                        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                            <h1 class="text-primary">TESTIMONI</h1>
                        </div>
                        <div class="testimonial-carousel owl-carousel wow fadeInUp" data-wow-delay="0.2s">
                            <?php while ($item = $result->fetch_object()): ?>
                                <div class="testimonial-item mx-auto" style="max-width: 900px;">
                                    <div class="card bg-dark">
                                        <div class="card-body">
                                            <div>
                                                <img src="../img/testimoni/<?= $item->img ?>"
                                                    alt="judul blog 1"
                                                    class="mb-2 mx-auto"
                                                    style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; display: block;">

                                            </div>
                                            <div>
                                                <h4 class="text-white"><?= htmlspecialchars($item->name) ?></h4>

                                            </div>

                                            <!-- Tampilkan Bintang -->
                                            <div class="mb-2">
                                                <?php
                                                $rating = intval($item->rating); // Pastikan rating dari DB berupa angka
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($i <= $rating) {
                                                        echo '<span style="color: #FFD700; font-size: 20px;">&#9733;</span>'; // Bintang aktif
                                                    } else {
                                                        echo '<span style="color: #ccc; font-size: 20px;">&#9733;</span>'; // Bintang kosong
                                                    }
                                                }
                                                ?>
                                            </div>
                                            <p class="fs-5 m-0 pb-3 text-white"><?= htmlspecialchars($item->status) ?></p>
                                            <p class="fs-5 text-white mb-4"><?= htmlspecialchars($item->message) ?></p>
                                            <!-- <div class="d-block">

                                            </div> -->
                                        </div>

                                    </div>
                                </div>
                            <?php endwhile ?>
                        </div>
                    </div>
                </div>
                <!-- Testimonial End -->
                <style>
                    /* Posisi tombol panah Owl Carousel */
                    .owl-nav {
                        position: absolute;
                        top: 50%;
                        width: 100%;
                        transform: translateY(-50%);
                        display: flex;
                        justify-content: space-between;
                        pointer-events: none;
                        /* biar klik cuma di tombol, bukan area kosong */
                    }

                    .owl-nav button {
                        background: #006aff !important;
                        /* biru sesuai contoh */
                        color: #fff !important;
                        border: none;
                        width: 40px;
                        height: 40px;
                        border-radius: 5px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        pointer-events: auto;
                        /* aktifin klik di tombol */
                    }

                    .owl-nav button span {
                        font-size: 20px;
                        /* ukuran ikon panah */
                        font-weight: bold;
                    }
                </style>