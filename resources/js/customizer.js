// customizer.js

document.addEventListener('DOMContentLoaded', function () {
    const colorModeSetting = 'color-mode'; // Kunci untuk localStorage
    const colorThemeSetting = 'color-theme'; // Kunci untuk localStorage

    // --- Fungsi untuk menerapkan mode warna ---
    function applyColorMode(mode) {
        document.documentElement.setAttribute('data-bs-theme', mode);
        localStorage.setItem(colorModeSetting, mode);
    }

    // --- Fungsi untuk menerapkan tema warna ---
    function applyColorTheme(themeClass) {
        // Hapus kelas tema sebelumnya
        document.body.classList.remove(
            'theme-color-default',
            'theme-color-blue',
            'theme-color-gray',
            'theme-color-red',
            'theme-color-yellow',
            'theme-color-pink'
        );
        // Tambahkan kelas tema baru
        document.body.classList.add(themeClass);
        localStorage.setItem(colorThemeSetting, themeClass);
    }

    // --- Ambil pengaturan dari localStorage saat halaman dimuat ---
    const savedMode = localStorage.getItem(colorModeSetting);
    const savedTheme = localStorage.getItem(colorThemeSetting);

    if (savedMode) {
        applyColorMode(savedMode);
        // Update UI (misalnya tombol aktif)
        document.querySelectorAll('[data-setting="color-mode"][data-name="color"]').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.value === savedMode) {
                btn.classList.add('active');
            }
        });
    } else {
        // Jika tidak ada, gunakan default (misalnya 'light')
        applyColorMode('light');
    }

    if (savedTheme) {
        applyColorTheme(savedTheme);
        // Update UI (misalnya tombol aktif)
        document.querySelectorAll('[data-setting="color-mode1"][data-name="color"]').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.value === savedTheme) {
                btn.classList.add('active');
            }
        });
    } else {
        // Jika tidak ada, gunakan default (misalnya 'theme-color-default')
        applyColorTheme('theme-color-default');
    }


    // --- Tambahkan event listener untuk tombol pengaturan ---
    document.querySelectorAll('[data-setting="color-mode"][data-name="color"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const mode = this.dataset.value;
            applyColorMode(mode);
            // Hapus kelas 'active' dari semua tombol mode
            document.querySelectorAll('[data-setting="color-mode"][data-name="color"]').forEach(b => b.classList.remove('active'));
            // Tambahkan kelas 'active' ke tombol yang diklik
            this.classList.add('active');
        });
    });

    document.querySelectorAll('[data-setting="color-mode1"][data-name="color"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const themeClass = this.dataset.value;
            applyColorTheme(themeClass);
            // Hapus kelas 'active' dari semua tombol tema
            document.querySelectorAll('[data-setting="color-mode1"][data-name="color"]').forEach(b => b.classList.remove('active'));
            // Tambahkan kelas 'active' ke tombol yang diklik
            this.classList.add('active');
        });
    });

    // --- Contoh tambahan: Scheme Direction (LTR/RTL) ---
    const dirModeSetting = 'dir-mode';
    const savedDir = localStorage.getItem(dirModeSetting);
    if (savedDir) {
        document.documentElement.dir = savedDir;
        document.querySelectorAll('[data-setting="dir-mode"][data-name="dir"]').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.value === savedDir) {
                btn.classList.add('active');
            }
        });
    }

    document.querySelectorAll('[data-setting="dir-mode"][data-name="dir"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const dir = this.dataset.value;
            document.documentElement.dir = dir;
            localStorage.setItem(dirModeSetting, dir);
            document.querySelectorAll('[data-setting="dir-mode"][data-name="dir"]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // --- Contoh tambahan: Sidebar Color ---
    const sidebarColorSetting = 'sidebar-color';
    const savedSidebarColor = localStorage.getItem(sidebarColorSetting);
    if (savedSidebarColor) {
        document.querySelector('.iq-sidebar').classList.remove('sidebar-white', 'sidebar-dark', 'sidebar-color', 'sidebar-transparent');
        document.querySelector('.iq-sidebar').classList.add(savedSidebarColor);
        document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-color"]').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.value === savedSidebarColor) {
                btn.classList.add('active');
            }
        });
    }

    document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-color"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const color = this.dataset.value;
            document.querySelector('.iq-sidebar').classList.remove('sidebar-white', 'sidebar-dark', 'sidebar-color', 'sidebar-transparent');
            document.querySelector('.iq-sidebar').classList.add(color);
            localStorage.setItem(sidebarColorSetting, color);
            document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-color"]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // --- Contoh tambahan: Sidebar Type ---
    const sidebarTypeSetting = 'sidebar-type';
    const savedSidebarType = localStorage.getItem(sidebarTypeSetting);
    if (savedSidebarType) {
        document.querySelector('.iq-sidebar').classList.remove('sidebar-mini', 'sidebar-hover', 'sidebar-boxed');
        document.querySelector('.iq-sidebar').classList.add(savedSidebarType);
        document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-type"]').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.value === savedSidebarType) {
                btn.classList.add('active');
            }
        });
    }

    document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-type"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.dataset.value;
            document.querySelector('.iq-sidebar').classList.remove('sidebar-mini', 'sidebar-hover', 'sidebar-boxed');
            document.querySelector('.iq-sidebar').classList.add(type);
            localStorage.setItem(sidebarTypeSetting, type);
            document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-type"]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // --- Contoh tambahan: Sidebar Item Style ---
    const sidebarItemSetting = 'sidebar-item';
    const savedSidebarItem = localStorage.getItem(sidebarItemSetting);
    if (savedSidebarItem) {
        document.querySelector('.iq-sidebar-menu').classList.remove('navs-rounded', 'navs-rounded-all', 'navs-pill', 'navs-pill-all');
        document.querySelector('.iq-sidebar-menu').classList.add(savedSidebarItem);
        document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-item"]').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.value === savedSidebarItem) {
                btn.classList.add('active');
            }
        });
    }

    document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-item"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const itemStyle = this.dataset.value;
            document.querySelector('.iq-sidebar-menu').classList.remove('navs-rounded', 'navs-rounded-all', 'navs-pill', 'navs-pill-all');
            document.querySelector('.iq-sidebar-menu').classList.add(itemStyle);
            localStorage.setItem(sidebarItemSetting, itemStyle);
            document.querySelectorAll('[data-setting="sidebar"][data-name="sidebar-item"]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // --- Contoh tambahan: Navbar Type ---
    // Catatan: Contoh ini mengasumsikan kelas diterapkan ke elemen navbar tertentu.
    // Kamu mungkin perlu menyesuaikan target elemen dan kelasnya berdasarkan struktur HTML kamu.
    const navbarTypeSetting = 'navbar-type';
    const navbarDefaultSetting = 'navbar-default'; // Untuk mengembalikan ke default
    const savedNavbarType = localStorage.getItem(navbarTypeSetting);
    const savedNavbarDefault = localStorage.getItem(navbarDefaultSetting);

    // Fungsi untuk menerapkan tipe navbar
    function applyNavbarType(type, isDefault = false) {
        const navbar = document.querySelector(this.dataset.target); // Gunakan data-target
        if (!navbar) return;

        // Hapus semua kelas navbar sebelumnya
        navbar.classList.remove('nav-glass', 'navs-bg-color', 'navs-sticky', 'navs-transparent');
        // Jika default, hapus semua dan kembalikan ke kondisi awal
        if (isDefault) {
            // Tidak perlu menambahkan kelas spesifik untuk default, cukup hapus yang lain
        } else {
            navbar.classList.add(type);
        }
    }

    // Terapkan saat halaman dimuat
    if (savedNavbarDefault === 'default') {
        // Jika default disimpan, hapus semua kelas tambahan
        document.querySelectorAll('[data-setting="navbar"][data-name="navbar-type"]').forEach(btn => {
            applyNavbarType.call(btn, btn.dataset.value, true);
        });
        document.querySelectorAll('[data-setting="navbar"][data-name="navbar-type"]').forEach(btn => btn.classList.remove('active'));
        document.querySelector('[data-setting="navbar"][data-name="navbar-default"]').classList.add('active');
    } else if (savedNavbarType) {
        // Jika tipe navbar disimpan, terapkan
        const targetBtn = document.querySelector(`[data-setting="navbar"][data-name="navbar-type"][data-value="${savedNavbarType}"]`);
        if (targetBtn) {
            applyNavbarType.call(targetBtn, savedNavbarType);
            document.querySelectorAll('[data-setting="navbar"][data-name="navbar-type"]').forEach(btn => btn.classList.remove('active'));
            targetBtn.classList.add('active');
        }
    }

    // Event listener untuk tipe navbar
    document.querySelectorAll('[data-setting="navbar"][data-name="navbar-type"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.dataset.value;
            applyNavbarType.call(this, type);
            localStorage.setItem(navbarTypeSetting, type);
            localStorage.removeItem(navbarDefaultSetting); // Hapus flag default
            document.querySelectorAll('[data-setting="navbar"][data-name="navbar-type"]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Event listener untuk tombol "Default Navbar"
    document.querySelector('[data-setting="navbar"][data-name="navbar-default"]').addEventListener('click', function() {
        document.querySelectorAll('[data-setting="navbar"][data-name="navbar-type"]').forEach(btn => {
            applyNavbarType.call(btn, btn.dataset.value, true); // Terapkan default
        });
        localStorage.removeItem(navbarTypeSetting); // Hapus tipe navbar
        localStorage.setItem(navbarDefaultSetting, 'default'); // Simpan flag default
        document.querySelectorAll('[data-setting="navbar"][data-name="navbar-type"]').forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
    });

    // --- Akhir dari contoh tambahan ---

});
