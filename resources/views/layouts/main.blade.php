<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Dashboard | Sistem Informasi Penggajian Karyawan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset('lte-4/dist/assets/img/misbahlogo.png') }}" type="image/png">

    <meta name="title" content="Dashboard | Sistem Informasi Penggajian Karyawan" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description"
        content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS." />
    <meta name="keywords"
        content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('lte-4/dist/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
        integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
        integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous" />

    {{-- CSS STANDAR BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

    {{-- CSS DATATABLES - WAJIB ADA --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css">

    {{-- Font Awesome (untuk ikon fas fa-edit, fas fa-trash-alt, dll.) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    {{-- Area untuk CSS khusus halaman anak --}}
    @stack('css')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="{{ url('dashboard') }}" class="nav-link">Home</a>
                    </li>
                    {{-- <li class="nav-item d-none d-md-block">
                        <a href="#" class="nav-link">Contact</a>
                    </li> --}}
                </ul>
                <ul class="navbar-nav ms-auto">
                    {{-- <li class="nav-item">
                        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                            <i class="bi bi-search"></i>
                        </a>
                    </li> --}}

                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
                    </li>

                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center"
                            data-bs-toggle="dropdown">
                            <img src="{{ asset(Auth::user()->foto ?? 'images/default-user.png') }}"
                                class="user-image rounded-circle shadow me-2" alt="Foto Profil" width="30"
                                height="30">
                            <span class="d-none d-md-inline">
                                @auth
                                    {{ Auth::user()->name }}
                                    @if (Auth::user()->role)
                                        - {{ ucfirst(Auth::user()->role) }}
                                    @endif
                                @else
                                    Guest
                                @endauth
                            </span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-lg">
                            <li class="dropdown-header text-center">
                                <strong>
                                    @auth
                                        {{ Auth::user()->name }}
                                        @if (Auth::user()->role)
                                            <small class="d-block text-muted">{{ ucfirst(Auth::user()->role) }}</small>
                                        @endif
                                    @else
                                        Guest
                                    @endauth
                                </strong>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('profile') }}">
                                    <i class="bi bi-person-circle me-2"></i> Profile
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <aside class="app-sidebar sidebar-colorful shadow" data-bs-theme="dark">
            <div class="sidebar-brand text-center py-3">
                <a href="{{ url('dashboard') }}"
                    class="brand-link text-decoration-none text-white fw-bold d-flex align-items-center justify-content-center px-1"
                    style="min-height: 50px;">
                    <img src="{{ asset('../lte-4/dist/assets/img/misbahlogo.png') }}" alt="Logo"
                        class="brand-image opacity-75 me-2" width="40" style="max-height: 40px;">

                    <span class="brand-text">
                        Klinik Utama<br>dr. Misbah Yossudarso
                    </span>
                </a>
            </div>
            <div class="sidebar-wrapper colorful-scroll">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">

                        {{-- DASHBOARD --}}
                        <li class="nav-item menu-open">
                            <a href="{{ url('dashboard') }}" class="nav-link active sidebar-item sidebar-item-blue">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        {{-- =================================== --}}
                        {{-- MENU KHUSUS ADMIN --}}
                        {{-- =================================== --}}
                        @if (Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
                            {{-- DATA MASTER --}}
                            <li class="nav-item">
                                <a href="#" class="nav-link sidebar-item sidebar-item-purple">
                                    <i class="nav-icon bi bi-folder-fill"></i>
                                    <p>Data Master <i class="nav-arrow bi bi-chevron-right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item"><a href="{{ url('jeniskaryawan') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Jenis Karyawan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ url('karyawan') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Karyawan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ url('gaji') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Gaji Pokok</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ url('tunjangan') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Tunjangan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ url('jasa_medis') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Jasa Medis</p>
                                        </a></li>
                                    {{-- <li class="nav-item"><a href="{{ url('bonus') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Bonus</p>
                                        </a></li> --}}
                                    <li class="nav-item"><a href="{{ url('user') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>User</p>
                                        </a></li>
                                </ul>
                            </li>

                            {{-- TRANSAKSI --}}
                            {{-- <li class="nav-item">
                                <a href="#" class="nav-link sidebar-item sidebar-item-green">
                                    <i class="nav-icon bi bi-clipboard-fill"></i>
                                    <p>Transaksi <i class="nav-arrow bi bi-chevron-right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item"><a href="{{ route('pinjaman.index') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Pinjaman</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ url('jadwalpenggajian') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Jadwal Penggajian</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ url('gaji') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Penggajian</p>
                                        </a></li>
                                </ul>
                            </li> --}}

                            {{-- PRESENSI (ADMIN: untuk persetujuan / manajemen) --}}
                            <li class="nav-item">
                                <a href="{{ route('presensi.index') }}"
                                    class="nav-link sidebar-item sidebar-item-orange">
                                    <i class="nav-icon bi bi-tree-fill"></i>
                                    <p>Presensi & Cuti</p>
                                </a>
                            </li>

                            {{-- LAPORAN (ADMIN) --}}
                            <li class="nav-item">
                                <a href="#" class="nav-link sidebar-item sidebar-item-red">
                                    <i class="nav-icon bi bi-table"></i>
                                    <p>Laporan <i class="nav-arrow bi bi-chevron-right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item"><a href="{{ url('laporan/karyawan') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Laporan Karyawan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ url('laporan/gaji') }}" class="nav-link"><i
                                                class="nav-icon bi bi-circle"></i>
                                            <p>Laporan Penggajian</p>
                                        </a></li>
                                </ul>
                            </li>
                        @endif

                        {{-- =================================== --}}
                        {{-- MENU KHUSUS PIMPINAN (Hanya Lihat) --}}
                        {{-- =================================== --}}
                        @if (Auth::user()->isPimpinan())
                            {{-- PRESENSI --}}
                            <li class="nav-item">
                                <a href="{{ route('pimpinan.presensi.index') }}"
                                    class="nav-link sidebar-item sidebar-item-orange">
                                    <i class="nav-icon bi bi-tree-fill"></i>
                                    <p>Rekap Presensi</p>
                                </a>
                            </li>

                            {{-- LAPORAN (PIMPINAN) --}}
                            <li class="nav-item">
                                <a href="#" class="nav-link sidebar-item sidebar-item-red">
                                    <i class="nav-icon bi bi-table"></i>
                                    <p>Rekap Data <i class="nav-arrow bi bi-chevron-right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    {{-- <li class="nav-item"><a href="{{ route('pimpinan.data.karyawan') }}"
                                            class="nav-link"><i class="nav-icon bi bi-circle"></i>
                                            <p>Daftar Karyawan</p>
                                        </a></li> --}}
                                    <li class="nav-item"><a href="{{ route('pimpinan.penggajian.index') }}"
                                            class="nav-link"><i class="nav-icon bi bi-circle"></i>
                                            <p>Data Penggajian</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ route('pimpinan.laporan.karyawan') }}"
                                            class="nav-link"><i class="nav-icon bi bi-circle"></i>
                                            <p>Laporan Karyawan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="{{ route('pimpinan.laporan.gaji') }}"
                                            class="nav-link"><i class="nav-icon bi bi-circle"></i>
                                            <p>Laporan Penggajian</p>
                                        </a></li>
                                </ul>
                            </li>
                        @endif

                        {{-- =================================== --}}
                        {{-- MENU KHUSUS KARYAWAN (Hanya Akses Pribadi) --}}
                        {{-- =================================== --}}
                        @if (Auth::user()->isKaryawan())
                            {{-- PRESENSI (KARYAWAN: untuk clock in/out) --}}
                            {{-- <li class="nav-item">
                                <a href="{{ route('presensi.masuk') }}"
                                    class="nav-link sidebar-item sidebar-item-orange">
                                    <i class="nav-icon bi bi-tree-fill"></i>
                                    <p>Presensi Harian</p>
                                </a>
                            </li> --}}
                            {{-- REKAP PRESENSI SAYA --}}
                            {{-- <li class="nav-item">
                                <a href="{{ route('rekap.saya') }}" class="nav-link sidebar-item sidebar-item-red">
                                    <i class="nav-icon bi bi-table"></i>
                                    <p>Rekap Presensi Saya</p>
                                </a>
                            </li> --}}
                            {{-- GAJI SAYA --}}
                            <li class="nav-item">
                                <a href="{{ route('gaji.saya') }}" class="nav-link sidebar-item sidebar-item-green">
                                    <i class="nav-icon bi bi-wallet-fill"></i>
                                    <p>Gaji Saya</p>
                                </a>
                            </li>
                        @endif

                        {{-- KALENDER (Untuk Admin dan Pimpinan, Karyawan bisa melihat jadwal) --}}
                        @if (Auth::user()->isAdmin() || Auth::user()->isPimpinan() || Auth::user()->isKaryawan())
                            <li class="nav-item">
                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('kalender.index') }}"
                                        class="nav-link sidebar-item sidebar-item-pink">
                                    @elseif (Auth::user()->isPimpinan())
                                        <a href="{{ route('pimpinan.kalender.index') }}"
                                            class="nav-link sidebar-item sidebar-item-pink">
                                        @else
                                            {{-- Karyawan --}}
                                            <a href="{{ url('kalender') }}"
                                                class="nav-link sidebar-item sidebar-item-pink">
                                @endif
                                <i class="nav-icon bi bi-pencil-square"></i>
                                <p>Kalender</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </aside>
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('judul')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            @yield('content')
        </main>
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Anything you want</div>
            <strong>
                Copyright &copy; 2014-2024&nbsp;
                <a href="https://adminlte.io" class="text-decoration-none">Nayla Tsabitah</a>.
            </strong>
            All rights reserved.
        </footer>
    </div>
    <div class="content-wrapper">


        <div class="content">
        </div>
    </div>

    {{-- BARIS PENTING: JQUERY HARUS DIMUAT PERTAMA UNTUK DATATABLES --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
    <script src="{{ url('lte-4/dist/js/adminlte.js') }}"></script>
    {{-- BARIS PENTING: DATATABLES JS HARUS DI SINI (SETELAH JQUERY) --}}
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>

    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
        integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ=" crossorigin="anonymous"></script>
    <script>
        const connectedSortables = document.querySelectorAll('.connectedSortable');
        connectedSortables.forEach((connectedSortable) => {
            let sortable = new Sortable(connectedSortable, {
                group: 'shared',
                handle: '.card-header',
            });
        });

        const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
        cardHeaders.forEach((cardHeader) => {
            cardHeader.style.cursor = 'move';
        });
    </script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
        integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script> --}}
    <script>
        // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
        // IT'S ALL JUST JUNK FOR DEMO
        // ++++++++++++++++++++++++++++++++++++++++++

        const sales_chart_options = {
            series: [{
                    name: 'Digital Goods',
                    data: [28, 48, 40, 19, 86, 27, 90],
                },
                {
                    name: 'Electronics',
                    data: [65, 59, 80, 81, 56, 55, 40],
                },
            ],
            chart: {
                height: 300,
                type: 'area',
                toolbar: {
                    show: false,
                },
            },
            legend: {
                show: false,
            },
            colors: ['#0d6efd', '#20c997'],
            dataLabels: {
                enabled: false,
            },
            stroke: {
                curve: 'smooth',
            },
            xaxis: {
                type: 'datetime',
                categories: [
                    '2023-01-01',
                    '2023-02-01',
                    '2023-03-01',
                    '2023-04-01',
                    '2023-05-01',
                    '2023-06-01',
                    '2023-07-01',
                ],
            },
            tooltip: {
                x: {
                    format: 'MMMM yyyy',
                },
            },
        };

        const sales_chart = new ApexCharts(
            document.querySelector('#revenue-chart'),
            sales_chart_options,
        );
        sales_chart.render();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
        integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/5.10.1/main.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/5.10.1/main.min.js"></script>


    <script>
        const visitorsData = {
            US: 398, // USA
            SA: 400, // Saudi Arabia
            CA: 1000, // Canada
            DE: 500, // Germany
            FR: 760, // France
            CN: 300, // China
            AU: 700, // Australia
            BR: 600, // Brazil
            IN: 800, // India
            GB: 320, // Great Britain
            RU: 3000, // Russia
        };

        // World map by jsVectorMap
        const map = new jsVectorMap({
            selector: '#world-map',
            map: 'world',
        });

        // Sparkline charts
        const option_sparkline1 = {
            series: [{
                data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021],
            }, ],
            chart: {
                type: 'area',
                height: 50,
                sparkline: {
                    enabled: true,
                },
            },
            stroke: {
                curve: 'straight',
            },
            fill: {
                opacity: 0.3,
            },
            yaxis: {
                min: 0,
            },
            colors: ['#DCE6EC'],
        };

        const sparkline1 = new ApexCharts(document.querySelector('#sparkline-1'), option_sparkline1);
        sparkline1.render();

        const option_sparkline2 = {
            series: [{
                data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],
            }, ],
            chart: {
                type: 'area',
                height: 50,
                sparkline: {
                    enabled: true,
                },
            },
            stroke: {
                curve: 'straight',
            },
            fill: {
                opacity: 0.3,
            },
            yaxis: {
                min: 0,
            },
            colors: ['#DCE6EC'],
        };

        const sparkline2 = new ApexCharts(document.querySelector('#sparkline-2'), option_sparkline2);
        sparkline2.render();

        const option_sparkline3 = {
            series: [{
                data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],
            }, ],
            chart: {
                type: 'area',
                height: 50,
                sparkline: {
                    enabled: true,
                },
            },
            stroke: {
                curve: 'straight',
            },
            fill: {
                opacity: 0.3,
            },
            yaxis: {
                min: 0,
            },
            colors: ['#DCE6EC'],
        };

        const sparkline3 = new ApexCharts(document.querySelector('#sparkline-3'), option_sparkline3);
        sparkline3.render();
    </script>

    {{-- BARIS PENTING: PANGGIL @stack('js') di sini --}}
    @stack('js')

</body>

</html>
