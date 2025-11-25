                <?php
                include '../config/connection.php';

                $achivmens = "SELECT * FROM achivmens LIMIT 4";
                $result = mysqli_query($connect, $achivmens) or die(mysqli_error($connect));
                ?>
                <style>
                    #penghargaan {
                        scroll-margin-top: 80px;
                    }
                    #team-item {
                        height: 500px;
                    }
                </style>
                <!-- Team Start -->
                <div id="penghargaan" class="container-fluid team py-5 bg-dark">
                    <div class="container py-5">
                        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                            <h1 class="display-4 mb-4 text-white">PENGHARGAAN</h1>
                        </div>
                        <div class="row gy-5 gy-lg-4 gx-4">
                            <?php while ($item = $result->fetch_object()): ?>
                                <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="0.2s" >
                                    <div class="team-item">
                                        <div class="team-img">
                                            <img src="../img/penghargaan/<?= $item->image ?>" alt="foto saya" class="profile-image img-fluid" height="400" width="500" style="display:block; margin:0 auto;">
                                        </div>
                                        <div class="team-content" style="height: 250px;">
                                            <h4 class="text-white"><?= $item->tittle ?></h4>
                                            <p class="mb-0 text-white"><?= $item->description ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile ?>
                            <div style="text-align:center;">
                                <a class="btn btn-primary mt-4" href="section1/penghargaan.php"><span>Selengkapnya</span></a>
                            </div>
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