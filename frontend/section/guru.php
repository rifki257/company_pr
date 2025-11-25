                <?php
                include '../config/connection.php';

                $teachers = "SELECT * FROM teachers ";
                $result = mysqli_query($connect, $teachers) or die(mysqli_error($connect));
                ?>
                <style>
                    #guru {
                        scroll-margin-top: 80px;
                    }
                </style>
                <!-- Features Start -->
                <div id="guru" class="container-fluid feature bg-dark py-5">
                    <div class="container py-5">
                        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                            <h1 class="display-4 mb-4 text-white">GURU</h1>
                        </div>
                        <div class="feature-carousel owl-carousel">
                            <?php while ($item = $result->fetch_object()): ?>
                                <div class="feature-item wow fadeInUp" data-wow-delay="0.2s">
                                    <div class="feature-img">
                                        <img src="../img/guru/<?= $item->tc_photo ?>" alt="foto saya" class="profile-image img-fluid" height="400" width="500" style="display:block; margin:0 auto;">
                                    </div>
                                    <div class="feature-content p-4">
                                        <h4 class="mb-3"><?= $item->tc_name ?></h4>
                                        <p class="mb-4"><?= $item->tc_major ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endwhile ?>
                        </div>
                        <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
                            <a href="section1/semuaguru.php" class="btn btn-primary mt-5"> <span>SEMUA GURU</span></a>
                        </div>
                    </div>
                </div>
                <!-- Features End -->
                <style>
                    .feature-img img {
                        object-fit: cover;
                        height: 400px;
                    }

                    .feature-carousel .owl-nav {
                        display: none !important;
                    }
                </style>