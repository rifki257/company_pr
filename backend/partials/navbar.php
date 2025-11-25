<?php
include_once '../../../config/connection.php'; // koneksi dulu
$messages = "SELECT * FROM messages ORDER BY created_at DESC";
$result = mysqli_query($connect, $messages) or die(mysqli_error($connect));

$users = "SELECT * FROM users";
$resultuser = mysqli_query($connect, $users) or die(mysqli_error($connect));
$user = $resultuser->fetch_object();


?>
<div class="main-panel">
    <div class="main-header">
        <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
                <a href="index.html" class="logo">
                    <img
                        src="../../tp/assets/img/kaiadmin/logo_light.svg"
                        alt="navbar brand"
                        class="navbar-brand"
                        height="20" />
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
            <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav
            class="navbar  navbar-header navbar-header-transparent navbar-expand-lg border-bottom" data-background-color="dark">
            <div class="container-fluid">
                <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                    <ul id="messageList"></ul>
                    <li class="nav-item topbar-icon dropdown hidden-caret">
                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            id="messageDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false">
                            <i class="fa fa-envelope"></i>
                            <span id="message-count" class="badge badge-danger"></span>
                        </a>
                        <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">

                            <li>
                                <div class="dropdown-title d-flex justify-content-between align-items-center">
                                    Pesan
                                </div>
                            </li>
                            <li>
                                <div class="message-notif-scroll scrollbar-outer">
                                    <div class="notif-center" id="notif-messages">
                                        <!-- Pesan akan diisi lewat JavaScript -->
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <!-- script 1 -->
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script>
                            function loadMessages() {
                                $.ajax({
                                    url: '../../pages/pesan/getmessage.php',
                                    type: 'GET',
                                    dataType: 'json',
                                    success: function(data) {
                                        // jumlah pesan belum dibaca
                                        $('#message-count').text(data.length);

                                        // isi daftar pesan
                                        let container = $('#notif-messages');
                                        container.empty();

                                        data.forEach(function(item) {
                                            container.append(`
                        <a href="../../pages/pesan/detail.php?id=${item.id}" 
                            class="message-item" 
                           data-id="${item.id}">
                            <div class="notif-img">
                                <i class="fas fa-user" style="color:black;"></i>
                            </div>
                            <div class="notif-content">
                                <span class="subject">${item.name}</span>
                                <span class="block">${item.message}</span>
                                <span class="time">${item.created_at}</span>
                            </div>
                        </a>
                    `);
                                        });

                                        // Event click: tandai pesan sudah dibaca sebelum pindah halaman
                                        $('.message-item').on('click', function(e) {
                                            e.preventDefault();
                                            let id = $(this).data('id');
                                            let url = $(this).attr('href');

                                            $.ajax({
                                                url: '../../pages/pesan/readmessage.php',
                                                type: 'POST',
                                                data: {
                                                    id: id
                                                },
                                                success: function() {
                                                    window.location.href = url; // pindah ke detail setelah update
                                                }
                                            });
                                        });
                                    }
                                });
                            }

                            // Load saat pertama kali
                            loadMessages();

                            // Auto-refresh tiap 5 detik
                            setInterval(loadMessages, 5000);

                            // Saat dropdown dibuka → opsional: tandai semua terbaca
                            $('#messageDropdown').on('show.bs.dropdown', function() {
                                $('#message-count').text('');

                                $.ajax({
                                    url: '../../pages/pesan/readmessage.php',
                                    type: 'POST',
                                    data: {
                                        all: true
                                    }, // kirim flag 'all'
                                    success: function() {
                                        console.log("Semua pesan ditandai sudah dibaca");
                                        loadMessages();
                                    }
                                });
                            });
                        </script>

                        <!-- profile -->
                    <li class="nav-item topbar-user dropdown hidden-caret me-3">
                        <a
                            class="dropdown-toggle profile-pic"
                            data-bs-toggle="dropdown"
                            href="#"
                            aria-expanded="false">
                            <div class="avatar-sm">
                                <img
                                    src="../../tp/assets/img/profliee.png"
                                    alt="..."
                                    class="avatar-img rounded-circle" />
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-user animated fadeIn">
                            <div class="dropdown-user-scroll scrollbar-outer">
                                <li>
                                    <div class="user-box">
                                        <div class="avatar-lg">
                                            <img
                                                src="../../tp/assets/img/profliee.png"
                                                alt="image profile"
                                                class="avatar-img rounded" />
                                        </div>
                                        <div class="u-text" style="align-content: center;">
                                            <div class="text-white mb-2">
                                                <?php
                                                if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
                                                    echo htmlspecialchars($_SESSION['username']) . " (" . ucfirst($_SESSION['role']) . ")";
                                                } else {
                                                    echo "Guest";
                                                }
                                                ?>
                                            </div>
                                            <a href="../../actions/anu_mas/logout.php"
                                                class="btn btn-xs btn-secondary btn-sm">Log Out</a>
                                        </div>
                                    </div>
                                </li>
                            </div>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End Navbar -->
    </div>