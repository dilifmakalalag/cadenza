<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Cadenza Music Jayapura</title>
    <link rel="shortcut icon" type="image/png"
        href="<?= base_url('/template/admin'); ?>/assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="<?= base_url('/template/admin'); ?>/assets/css/styles.min.css" />
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!--  App Topstrip -->

        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="<?= base_url('/dashboard') ?>" class="text-nowrap logo-img">
                        Cadenza Music Jayapura
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-6"></i>
                    </div>
                </div>
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Menu-menu</span>
                        </li>

                        <!-- Dashboard -->
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?= base_url('/dashboard') ?>" aria-expanded="false">
                                <i class="ti ti-atom"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <!-- ================================== -->
                        <!-- DATA INSTRUKTUR -->
                        <!-- ================================== -->
                        <li class="sidebar-item">
                            <a class="sidebar-link justify-content-between" href="<?= base_url('instruktur') ?>"
                                aria-expanded="false">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex">
                                        <i class="ti ti-man"></i>
                                    </span>
                                    <span class="hide-menu">Data Instruktur</span>
                                </div>
                            </a>
                        </li>

                        <!-- ================================== -->
                        <!-- DATA SISWA -->
                        <!-- ================================== -->
                        <li class="sidebar-item">
                            <a class="sidebar-link justify-content-between" href="<?= base_url('siswa') ?>"
                                aria-expanded="false">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex">
                                        <i class="ti ti-aperture"></i>
                                    </span>
                                    <span class="hide-menu">Data Siswa</span>
                                </div>
                            </a>
                        </li>

                        <!-- ================================== -->
                        <!-- DATA NILAI -->
                        <!-- ================================== -->
                        <li class="sidebar-item">
                            <a class="sidebar-link justify-content-between" href="<?= base_url('nilai') ?>"
                                aria-expanded="false">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex">
                                        <i class="ti ti-book"></i>
                                    </span>
                                    <span class="hide-menu">Data Nilai</span>
                                </div>
                            </a>
                        </li>

                        <!-- ================================== -->
                        <!-- DATA PAKET -->
                        <!-- ================================== -->
                        <li class="sidebar-item">
                            <a class="sidebar-link justify-content-between" href="<?= base_url('paket') ?>"
                                aria-expanded="false">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex">
                                        <i class="ti ti-package"></i>
                                    </span>
                                    <span class="hide-menu">Data Paket</span>
                                </div>
                            </a>
                        </li>

                        <!-- ================================== -->
                        <!-- DATA GALERI -->
                        <!-- ================================== -->
                        <li class="sidebar-item">
                            <a class="sidebar-link justify-content-between" href="<?= base_url('galeri') ?>"
                                aria-expanded="false">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex">
                                        <i class="ti ti-photo"></i>
                                    </span>
                                    <span class="hide-menu">Data Galeri</span>
                                </div>
                            </a>
                        </li>

                        <!-- ================================== -->
                        <!-- DATA TESTIMONI -->
                        <!-- ================================== -->
                        <li class="sidebar-item">
                            <a class="sidebar-link justify-content-between" href="<?= base_url('testimoni') ?>"
                                aria-expanded="false">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex">
                                        <i class="ti ti-report"></i>
                                    </span>
                                    <span class="hide-menu">Data Testimoni</span>
                                </div>
                            </a>
                        </li>

                        <!-- ================================== -->
                        <!-- DATA QR -->
                        <!-- ================================== -->
                        <!-- <li class="sidebar-item">
                            <a class="sidebar-link justify-content-between" href="<?= base_url('/scan') ?>"
                                aria-expanded="false">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex">
                                        <i class="ti ti-scan"></i>
                                    </span>
                                    <span class="hide-menu">Data QR</span>
                                </div>
                            </a>
                        </li> -->

                        <!-- ================================== -->
                        <!-- MENU AKUN -->
                        <!-- ================================== -->
                        <!-- <li class="nav-small-cap mt-5">
                            <iconify-icon icon="solar:user-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Akun</span>
                        </li> -->

                        <!-- Logout -->
                        <li class="sidebar-item">
                            <a class="sidebar-link justify-content-between" href="<?= base_url('logout') ?>"
                                aria-expanded="false">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="d-flex">
                                        <i class="ti ti-logout"></i>
                                    </span>
                                    <span class="hide-menu">Logout</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>


                    </ul>
                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <img src="<?= base_url('/template/admin'); ?>/assets/images/profile/user-1.jpg"
                                        alt="" width="35" height="35" class="rounded-circle" />
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <!-- <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">My Profile</p>
                                        </a>
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-mail fs-6"></i>
                                            <p class="mb-0 fs-3">My Account</p>
                                        </a>
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-list-check fs-6"></i>
                                            <p class="mb-0 fs-3">My Task</p>
                                        </a> -->
                                        <a href="<?= base_url('logout') ?>"
                                            class="btn btn-outline-danger mx-3 mt-2 d-block">Logout</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!--  Header End -->
            <div class="body-wrapper-inner">
                <div class="container-fluid">
                    <?=  $this->renderSection('content') ?>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= base_url('/template/admin'); ?>/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="<?= base_url('/template/admin'); ?>/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('/template/admin'); ?>/assets/js/sidebarmenu.js"></script>
    <script src="<?= base_url('/template/admin'); ?>/assets/js/app.min.js"></script>
    <script src="<?= base_url('/template/admin'); ?>/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="<?= base_url('/template/admin'); ?>/assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="<?= base_url('/template/admin'); ?>/assets/js/dashboard.js"></script>
    <!-- solar icons -->
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.17/dist/sweetalert2.all.min.js"></script>
</body>

</html>