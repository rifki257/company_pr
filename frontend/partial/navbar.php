<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" style="height: 80px;">
    <div class="container d-flex align-items-center">

        <!-- Logo + Nama -->
        <div class="navbar-brand d-flex align-items-center bg-white" href="index.php">
            <img src="/pekael/company_pr/img/tonavbar/logoygbener.png" alt="Logo" width="50" height="50" class="me-2">
            <span class="fw-bold text-primary">SMKN 3 BANJAR</span>
        </div>

        <!-- Button Responsive -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav ms-auto d-flex align-items-center">

                <!-- 🔹 Link biasa (3) -->
                <li class="nav-item">
                    <a href="index.php#hero" class="nav-link active">Beranda</a>
                </li>
                <li class="nav-item">
                    <a href="index.php#about" class="nav-link">Tentang</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profilDropdown" role="button" data-bs-toggle="dropdown">
                        Profil
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php#kepalasekolah">Kepala Sekolah</a></li>
                        <li><a class="dropdown-item" href="index.php#visimisi">Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="index.php#guru">Guru</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="akademikDropdown" role="button" data-bs-toggle="dropdown">
                        Akademik
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php#jurusan">Jurusan</a></li>
                        <li><a class="dropdown-item" href="index.php#organisasi">Organisasi</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="infoDropdown" role="button" data-bs-toggle="dropdown">
                        Informasi
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php#pengumuman">Pengumuman</a></li>
                        <li><a class="dropdown-item" href="index.php#penghargaan">Penghargaan</a></li>
                        <li><a class="dropdown-item" href="index.php#berita">Berita</a></li>
                        <li><a class="dropdown-item" href="index.php#galeri">Galeri</a></li>
                        <li><a class="dropdown-item" href="index.php#testimoni">Testimoni</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="section1/pesan.php" class="nav-link">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- Navbar End -->
<script>
    // Tangani klik pada semua link navbar
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        link.addEventListener('click', function() {
            // Hapus active dari semua link
            document.querySelectorAll('.navbar-nav .nav-link').forEach(el => el.classList.remove('active'));
            // Tambahkan active ke link yang diklik
            this.classList.add('active');
        });
    });
</script>

<style>
    .navbar-nav .nav-link {
        color: #555;
        padding: 0.5rem 1rem;
    }

    .navbar-nav .nav-link.active,
    .navbar-nav .nav-link:hover {
        color: #0d6efd;
        font-weight: bold;
    }
</style>