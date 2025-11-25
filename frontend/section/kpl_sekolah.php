                    <?php
                    include '../config/connection.php';

                    $headmasters = "SELECT * FROM headmasters";
                    $result = mysqli_query($connect, $headmasters) or die(mysqli_error($connect));
                    $item = $result->fetch_object()
                    ?>
                    <style>
                        #kepalasekolah {
                            scroll-margin-top: 80px;
                        }

                        .text-container {
                            max-height: 290px;
                            overflow: hidden;
                            position: relative;
                            transition: max-height 0.3s ease;
                        }

                        .text-container.expanded {
                            max-height: 1000px;
                        }

                        .lihat-selengkapnya {
                            color: blue;
                            text-decoration: underline;
                            cursor: pointer;
                            display: inline-block;
                            margin-top: 5px;
                        }

                        .bg-dark {
                            background-color: #1a1a40 !important;
                        }
                    </style>
                    <div id="kepalasekolah" class="container-fluid pt-5 bg-dark">
                        <div id="course" class="container pb-5 pt-4">
                            <div class="row g-5">
                                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s -auto ">
                                    <div class="goal-content">
                                        <h1 class="display-4 mb-4 text-white">SAMBUTAN KEPALA SEKOLAH</h1>
                                        <div class="goal-item d-flex p-4">
                                            <div>
                                                <div>
                                                    <div class="text-container" id="textBox<?= $item->id ?>">
                                                        <p class="text-white mb-0"><?= $item->hm_description ?></p>
                                                    </div>
                                                    <a href="javascript:void(0);" class="lihat-selengkapnya" onclick="toggleText(<?= $item->id ?>)">Lihat Selengkapnya</a>
                                                </div>
                                                <script>
                                                    function toggleText(id) {
                                                        const box = document.getElementById("textBox" + id);
                                                        const link = box.nextElementSibling;

                                                        if (box.classList.contains("expanded")) {
                                                            box.classList.remove("expanded");
                                                            link.textContent = "Lihat Selengkapnya";
                                                        } else {
                                                            box.classList.add("expanded");
                                                            link.textContent = "Sembunyikan";
                                                        }
                                                    }
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.2s">
                                    <div class="card" style="margin-top: 120px; width: 300px; margin-left:auto; margin-right:auto;">
                                        <div class="card-body text-center">
                                            <img src="../img/kpl_sekolah/<?= $item->hm_photo ?>"
                                                alt="foto saya"
                                                class="profile-image img-fluid"
                                                style="height: 230px; width: auto; object-fit: contain; display:block; margin:0 auto; border-radius: 10px;">
                                            <h4 class="text-dark text-center mt-3"><?= $item->hm_name ?></h4>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                    <!-- Fitness Goal End -->