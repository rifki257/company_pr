            <?php
            include '../config/connection.php';

            $organisasis = "SELECT * FROM organisasis";
            $result = mysqli_query($connect, $organisasis) or die(mysqli_error($connect));
            ?>
            <style>
                #organisasi {
                    scroll-margin-top: 80px;
                }
            </style>
            <!-- Blog Start -->
            <div id="organisasi" class="container-fluid blog py-5 bg-dark">
                <div class="container py-5">
                    <div class="text-center pb-5 wow fadeInUp" data-wow-delay="0.2s">
                        <h1 class="display-4 mb-4 text-white">ORGANISASI</h1>
                    </div>
                    <div class="blog-carousel owl-carousel">
                        <?php while ($item = $result->fetch_object()): ?>
                            <div class="card bg-white">
                                <div class="card-body">
                                    <div class="blog-item wow fadeInUp" data-wow-delay="0.2s" style="height: 460;">
                                        <div class="blog-img p-4 pb -0">
                                            <div>
                                                <img src="../img/organisasi/<?= $item->image ?>" alt="foto saya" class="profile-image img-fluid" height="30%" style="display:block; margin:0 auto;">
                                            </div>
                                        </div>
                                        <div class="blog-content p-4 bg-dark">
                                            <div class="blog-comment d-flex bg-white justify-content-between py-2 px-3">
                                                <div class="small"><span class="fa fa-user text-primary me-2"></span>Advisor</div>
                                                <div class="small"><span class="text-primary me-2"></span><?= $item->advisor ?></div>
                                            </div>
                                            <div href="#" class="h4 d-inline-block my-3 text-white"><?= $item->name ?></div>
                                            <p class="mb-3 text-truncate text-white" style="max-width: 600px;"><?= $item->description ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile ?>
                    </div>
                    <div class="d-flex justify-content-end ">
                        <a href="section1/detailorga.php" class="btn btn-dark"> <span class="me-2">DETAIL</span></a>
                    </div>

                </div>
            </div>
            <!-- Blog End -->
            <style>
                #tml {
                    position: absolute;
                    bottom: 13px;
                    /* jarak dari bawah card */
                    left: 42%;
                    width: fit-content;
                    /* tombol tetap menyesuaikan */
                }
            </style>