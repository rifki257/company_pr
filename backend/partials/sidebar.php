<style>
    .logo-text {
        font-family: simple-line-icons;
    }
</style>
<div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
                <div href="index.html" class="logo">
                    <img
                        src="../../tp/assets/img/kaiadmin/logoygbener.png"
                        alt="navbar brand"
                        class="navbar-brand mt-3"
                        height="60" />
                    <span class="logo-text text-white ms-2 mt-3">SMKN 3 BANJAR</span>
                </div>
            </div>
            <!-- End Logo Header -->
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
        </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'dashboard') !== false ? 'active' : '' ?>">
                        <a href="../dashboard/index.php" aria-expanded="false">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'user') !== false ? 'active' : '' ?>">
                            <a href="../user/index.php" aria-expanded="false">
                                <i class="fas fa-user"></i>
                                <p>User</p>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'all_logs') !== false ? 'active' : '' ?>">
                            <a href="../activity/all_logs.php" aria-expanded="false">
                                <i class="fas fa-clipboard-list"></i>
                                <p>Log Aktivitas</p>
                            </a>
                        </li>
                    <?php endif; ?>


                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Komponen</h4>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'about') !== false ? 'active' : '' ?>">
                            <a
                                href="../about/index.php"
                                aria-expanded="false">
                                <i class="fas fa-info-circle"></i>
                                <p>Tentang Kami</p>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'blog') !== false ? 'active' : '' ?>">
                        <a
                            href="../blog/index.php"
                            aria-expanded="false">
                            <i class="fas fa-newspaper"></i>
                            <p>Berita</p>
                        </a>
                    </li>
                    <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'penghargaan') !== false ? 'active' : '' ?>">
                        <a
                            href="../penghargaan/index.php"
                            aria-expanded="false">
                            <i class="fas fa-award"></i>
                            <p>Penghargaan</p>
                        </a>
                    </li>
                    <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'pengumuman') !== false ? 'active' : '' ?>">
                        <a
                            href="../pengumuman/index.php"
                            aria-expanded="false">
                            <i class="fas fa-bullhorn"></i>
                            <p>Pengumuman</p>
                        </a>
                    </li>
                    <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'galeri') !== false ? 'active' : '' ?>">
                        <a
                            href="../galeri/index.php"
                            aria-expanded="false">
                            <i class="fas fa-images"></i>
                            <p>Galeri</p>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'kpl_sekolah') !== false ? 'active' : '' ?>">
                            <a
                                href="../kpl_sekolah/index.php"
                                aria-expanded="false">
                                <i class="fas fa-user-tie"></i>
                                <p>Kepala sekolah</p>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'jurusan') !== false ? 'active' : '' ?>">
                            <a
                                href="../jurusan/index.php"
                                aria-expanded="false">
                                <i class="fas fa-graduation-cap"></i>
                                <p>Jurusan</p>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'organisasi') !== false ? 'active' : '' ?>">
                            <a
                                href="../organisasi/index.php"
                                aria-expanded="false">
                                <i class="fas fa-user"></i>
                                <p>Organisasi</p>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'sosmed') !== false ? 'active' : '' ?>">
                            <a
                                href="../sosmed/index.php"
                                aria-expanded="false">
                                <i class="fas fa-share-alt"></i>
                                <p>Sosial Media</p>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'guru') !== false ? 'active' : '' ?>">
                            <a
                                href="../guru/index.php"
                                aria-expanded="false">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <p>Guru</p>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'testimoni') !== false ? 'active' : '' ?>">
                        <a
                            href="../testimoni/index.php"
                            aria-expanded="false">
                            <i class="fas fa-comment-dots"></i>
                            <p>Testimoni</p>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'visimis') !== false ? 'active' : '' ?>">
                            <a
                                href="../visimisi/index.php"
                                aria-expanded="false">
                                <i class="fas fa-bullseye"></i>
                                <p>Visi misi</p>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'contact') !== false ? 'active' : '' ?>">
                            <a
                                href="../contact/index.php"
                                aria-expanded="false">
                                <i class="fas fa-envelope"></i>
                                <p>Kontak</p>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item <?= strpos($_SERVER['PHP_SELF'], 'pesan') !== false ? 'active' : '' ?>">
                        <a
                            href="../pesan/index.php"
                            aria-expanded="false">
                            <i class="fas fa-comments"></i>
                            <p>Pesan</p>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </div>