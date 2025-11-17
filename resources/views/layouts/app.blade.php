<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'POS Laravel 12')</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/core/libs.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/aos/dist/aos.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=2.0.0') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.min.css?v=2.0.0') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/dark.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/customizer.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/rtl.min.css') }}" />
</head>

<body class="color-mode-light sidebar-white">

    <!-- Loader -->
    <div id="loading">
        <div class="loader simple-loader">
            <div class="loader-body"></div>
        </div>
    </div>

    @include('layouts.sidebar')

    <main class="main-content">
        @include('layouts.navbar')

        <div class="iq-navbar-header" style="height: 150px;"></div>

        <div class="container-fluid content-inner mt-n5 py-0">
            @yield('content')
        </div>

        @include('layouts.footer')
    </main>

    <!-- Settings Button -->
    <a class="btn btn-fixed-end btn-warning btn-icon btn-setting" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" role="button" title="Settings">
        <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg" class="animated-rotate icon-24">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M20.8064 7.62361L20.184 6.54352C19.6574 5.6296 18.4905 5.31432 17.5753 5.83872V5.83872C17.1397 6.09534 16.6198 6.16815 16.1305 6.04109C15.6411 5.91402 15.2224 5.59752 14.9666 5.16137C14.8021 4.88415 14.7137 4.56839 14.7103 4.24604V4.24604C14.7251 3.72922 14.5302 3.2284 14.1698 2.85767C13.8094 2.48694 13.3143 2.27786 12.7973 2.27808H11.5433C11.0367 2.27807 10.5511 2.47991 10.1938 2.83895C9.83644 3.19798 9.63693 3.68459 9.63937 4.19112V4.19112C9.62435 5.23693 8.77224 6.07681 7.72632 6.0767C7.40397 6.07336 7.08821 5.98494 6.81099 5.82041V5.82041C5.89582 5.29601 4.72887 5.61129 4.20229 6.52522L3.5341 7.62361C3.00817 8.53639 3.31916 9.70261 4.22975 10.2323V10.2323C4.82166 10.574 5.18629 11.2056 5.18629 11.8891C5.18629 12.5725 4.82166 13.2041 4.22975 13.5458V13.5458C3.32031 14.0719 3.00898 15.2353 3.5341 16.1454V16.1454L4.16568 17.2346C4.4124 17.6798 4.82636 18.0083 5.31595 18.1474C5.80554 18.2866 6.3304 18.2249 6.77438 17.976V17.976C7.21084 17.7213 7.73094 17.6516 8.2191 17.7822C8.70725 17.9128 9.12299 18.233 9.37392 18.6717C9.53845 18.9489 9.62686 19.2646 9.63021 19.587V19.587C9.63021 20.6435 10.4867 21.5 11.5433 21.5H12.7973C13.8502 21.5001 14.7053 20.6491 14.7103 19.5962V19.5962C14.7079 19.088 14.9086 18.6 15.2679 18.2407C15.6272 17.8814 16.1152 17.6807 16.6233 17.6831C16.9449 17.6917 17.2594 17.7798 17.5387 17.9394V17.9394C18.4515 18.4653 19.6177 18.1544 20.1474 17.2438V17.2438L20.8064 16.1454C21.0615 15.7075 21.1315 15.186 21.001 14.6964C20.8704 14.2067 20.55 13.7894 20.1108 13.5367V13.5367C19.6715 13.284 19.3511 12.8666 19.2206 12.3769C19.09 11.8873 19.16 11.3658 19.4151 10.928C19.581 10.6383 19.8211 10.3982 20.1108 10.2323V10.2323C21.0159 9.70289 21.3262 8.54349 20.8064 7.63277V7.63277V7.62361Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <circle cx="12.1747" cy="11.8891" r="2.63616" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></circle>
        </svg>
    </a>

@include('layouts.settings')

<script src="{{ asset('assets/js/core/libs.min.js') }}"></script>
<script src="{{ asset('assets/js/core/external.min.js') }}"></script>
<script src="{{ asset('assets/js/hope-ui.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function applySettings() {
        const body = document.body;

        // Mode warna: light, dark, auto
        let color = localStorage.getItem('color') || 'light';
        body.classList.remove('color-mode-light', 'color-mode-dark', 'color-mode-auto');
        body.classList.add('color-mode-' + color);

        // Sidebar color
        let sidebarColor = localStorage.getItem('sidebar-color') || 'sidebar-white';
        body.classList.remove('sidebar-white', 'sidebar-dark', 'sidebar-color', 'sidebar-transparent');
        body.classList.add(sidebarColor);

        // Sidebar type
        let sidebarType = localStorage.getItem('sidebar-type') || '';
        let sidebar = document.querySelector('#sidebar');
        if (sidebar) {
            sidebar.classList.remove('sidebar-mini', 'sidebar-hover', 'sidebar-boxed');
            if (sidebarType) sidebar.classList.add(sidebarType);
        }

        // Sidebar item style
        let sidebarItem = localStorage.getItem('sidebar-item') || '';
        let menu = document.querySelector('.sidebar-menu');
        if (menu) {
            menu.classList.remove('navs-rounded', 'navs-rounded-all', 'navs-pill', 'navs-pill-all');
            if (sidebarItem) menu.classList.add(sidebarItem);
        }

        // Navbar style
        let navbarType = localStorage.getItem('navbar-type') || 'default';
        let navbar = document.querySelector('.iq-navbar');
        if (navbar) {
            navbar.classList.remove('nav-glass', 'navs-bg-color', 'navs-sticky', 'navs-transparent');
            if (navbarType !== 'default') navbar.classList.add(navbarType);
        }

        // Document direction
        let dir = localStorage.getItem('dir') || 'ltr';
        document.documentElement.setAttribute('dir', dir);
    }

    function updateActiveButtons(name, value) {
        document.querySelectorAll('[data-name="' + name + '"]').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-value') === value);
        });
    }

    // Event listener untuk semua elemen data-setting
    document.querySelectorAll('[data-setting]').forEach(btn => {
        btn.addEventListener('click', () => {
            const name = btn.getAttribute('data-name');
            const value = btn.getAttribute('data-value');
            if (name && value) {
                localStorage.setItem(name, value);
                updateActiveButtons(name, value);
                applySettings();
            }
        });
    });

    // Set tombol aktif berdasarkan localStorage pada load page
    ['color', 'sidebar-color', 'sidebar-type', 'sidebar-item', 'navbar-type', 'dir'].forEach(name => {
        const val = localStorage.getItem(name);
        if(val) updateActiveButtons(name, val);
    });

    applySettings();
});
</script>

    @stack('scripts')
</body>
</html>