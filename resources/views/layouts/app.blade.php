<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#07100b">

    <title>@yield('title', 'Admin Panel') | Royal Restaurant</title>

    <script>
        const savedTheme = localStorage.getItem('royal-theme-v2') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);

        if (localStorage.getItem('royal-sidebar') === 'collapsed'
            && window.innerWidth >= 1024) {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: ['selector', '[data-theme="dark"]'],
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        display: ['Playfair Display', 'serif']
                    },
                    colors: { gold: '#d6ad69' }
                }
            }
        };
    </script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style type="text/tailwindcss">
        :root {
            --gold: #d6ad69;
            --bg: #edf1f7;
            --surface: #ffffff;
            --text: #111827;
            --muted: #667085;
            --border: #d7deea;
        }

        [data-theme="dark"] {
            --bg: #080e18;
            --surface: #101827;
            --text: #f5f7fb;
            --muted: #9aa7ba;
            --border: #26344a;
            color-scheme: dark;
        }

        @layer components {
            .surface { @apply rounded-[18px] border border-[var(--border)] bg-[var(--surface)]; }

            .muted { color: var(--muted); }
            .gold { color: var(--gold); }

            .admin-add-btn {
                @apply rounded-xl px-4 py-2.5 font-bold text-[#172338]
                    bg-[#d6ad69]
                hover:-translate-y-0.5 transition;
            }

            .admin-danger-btn {
                @apply rounded-xl px-4 py-2.5 text-white font-bold
                bg-gradient-to-r from-red-500 to-red-700
                hover:-translate-y-0.5 transition;
            }

            .admin-table {
                @apply w-full border-separate border-spacing-0;
            }

            .admin-table th { @apply bg-[var(--bg)] text-[var(--muted)] font-bold; }

            .admin-table th,
            .admin-table td {
                @apply border-b border-[var(--border)] px-4 py-3;
            }
        }

        #adminMain .surface,
        #adminMain .panel {
            border: 1px solid var(--border) !important;
            border-radius: 16px !important;
            background-color: var(--surface) !important;
            color: var(--text);
        }

        #adminMain .admin-stat-card {
            display: flex;
            min-height: 112px;
            min-width: 0;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            border: 1px solid #26344a !important;
            border-radius: 16px !important;
            padding: 16px !important;
            color: #f5f7fb !important;
            background: linear-gradient(145deg, #172033 0%, #111827 58%, #0b1120 100%) !important;
            box-shadow: 0 10px 24px rgba(8, 14, 24, .14);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        #adminMain .admin-stat-card:hover {
            transform: translateY(-2px);
            border-color: #3a4a63 !important;
            box-shadow: 0 14px 28px rgba(8, 14, 24, .18);
        }

        #adminMain .admin-stat-card--xl {
            display: none;
        }

        @media (min-width: 1280px) {
            #adminMain .admin-stat-card--xl {
                display: flex;
            }
        }

        #adminMain .admin-stat-label {
            color: #9aa7ba !important;
        }

        #adminMain .admin-stat-icon {
            width: 40px !important;
            height: 40px !important;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 12px !important;
            color: #d6ad69 !important;
            background: rgba(214, 173, 105, .10) !important;
            border: 1px solid rgba(214, 173, 105, .08);
        }

        #adminMain .admin-stat-card:nth-child(1) .admin-stat-icon {
            color: #f6c65b !important;
            background: rgba(245, 158, 11, .10) !important;
            border-color: rgba(245, 158, 11, .10) !important;
        }

        #adminMain .admin-stat-card:nth-child(2) .admin-stat-icon {
            color: #60a5fa !important;
            background: rgba(59, 130, 246, .10) !important;
            border-color: rgba(59, 130, 246, .10) !important;
        }

        #adminMain .admin-stat-card:nth-child(3) .admin-stat-icon {
            color: #34d399 !important;
            background: rgba(16, 185, 129, .10) !important;
            border-color: rgba(16, 185, 129, .10) !important;
        }

        #adminMain .admin-stat-card:nth-child(4) .admin-stat-icon {
            color: #c084fc !important;
            background: rgba(168, 85, 247, .10) !important;
            border-color: rgba(168, 85, 247, .10) !important;
        }

        #adminMain button {
            display: inline-flex !important;
            height: 36px !important;
            min-height: 36px !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            border-radius: 12px !important;
            padding: 8px 12px !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            line-height: 1.25 !important;
            box-sizing: border-box;
        }

        #adminMain button:disabled {
            cursor: not-allowed;
            opacity: .55;
            transform: none;
        }

        #adminMain button[class~="h-8"][class~="w-8"] {
            width: 32px !important;
            height: 32px !important;
            padding: 0 !important;
            border-radius: 10px !important;
        }

        #adminMain button[class~="h-10"][class~="w-10"] {
            width: 36px !important;
            height: 36px !important;
            padding: 0 !important;
        }

        #adminMain a[class~="h-8"][class~="w-8"] {
            display: inline-flex !important;
            width: 32px !important;
            height: 32px !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            border-radius: 10px !important;
        }

        #adminMain a[class~="h-10"][class~="w-10"] {
            width: 36px !important;
            height: 36px !important;
            padding: 0 !important;
            border-radius: 12px !important;
        }

        #adminMain .admin-add-btn,
        #adminMain .admin-danger-btn,
        #adminMain .gold-btn,
        #adminMain .white-gold-btn,
        #adminMain .menu-gold-btn,
        #adminMain .menu-danger-btn,
        #adminMain .res-gold-btn {
            display: inline-flex !important;
            height: 36px !important;
            min-height: 36px !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            border-radius: 12px !important;
            padding: 8px 12px !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            line-height: 1.25 !important;
            text-decoration: none !important;
            box-sizing: border-box;
        }

        #adminMain .admin-add-btn,
        #adminMain .gold-btn,
        #adminMain .menu-gold-btn,
        #adminMain .res-gold-btn {
            border: 1px solid transparent !important;
            color: #172338 !important;
            background: #d6ad69 !important;
            box-shadow: 0 4px 12px rgba(161, 123, 65, .24) !important;
        }

        #adminMain .admin-danger-btn,
        #adminMain .menu-danger-btn {
            border: 1px solid transparent !important;
            color: #fff !important;
            background: linear-gradient(135deg, #ef4444, #b91c1c) !important;
            box-shadow: 0 4px 12px rgba(185, 28, 28, .2) !important;
        }

        #adminMain .white-gold-btn {
            border: 1px solid var(--border) !important;
            color: var(--text) !important;
            background: var(--surface) !important;
            box-shadow: none !important;
        }

        #adminMain .reports-page .range-chip,
        #adminMain .reports-page .seg button {
            display: inline-flex !important;
            height: 36px !important;
            min-height: 36px !important;
            align-items: center !important;
            justify-content: center !important;
            border: 1px solid var(--border) !important;
            border-radius: 12px !important;
            padding: 8px 12px !important;
            color: var(--text) !important;
            background: var(--surface) !important;
            box-shadow: none !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            line-height: 1.25 !important;
        }

        #adminMain .reports-page .range-chip.is-active,
        #adminMain .reports-page .seg button.on {
            border-color: transparent !important;
            color: #172338 !important;
            background: #d6ad69 !important;
        }

        #adminMain .admin-add-btn:hover,
        #adminMain .gold-btn:hover,
        #adminMain .menu-gold-btn:hover,
        #adminMain .res-gold-btn:hover {
            filter: brightness(1.05);
        }

        #adminMain a[class~="h-8"][class~="w-8"]:hover,
        #adminMain a[class~="h-10"][class~="w-10"]:hover { filter: brightness(1.05); }

        #adminMain .admin-add-btn:disabled,
        #adminMain .admin-danger-btn:disabled,
        #adminMain .gold-btn:disabled,
        #adminMain .white-gold-btn:disabled {
            cursor: not-allowed;
            opacity: .55;
            transform: none;
        }

        html, body {
            min-height: 100%;
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
            scrollbar-width: none;
        }

        body { min-height: 100vh; }

        #adminMain {
            min-height: 100vh;
            min-width: 0;
            display: flex;
            flex: 1 1 auto;
            flex-direction: column;
        }

        #adminMain > .page-content {
            flex: 1 0 auto;
            min-width: 0;
            width: 100%;
        }

        #adminMain footer {
            margin-top: auto;
            flex-shrink: 0;
            width: 100%;
        }

        .mobile-table,
        .overflow-x-auto {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .mobile-table table { min-width: 650px; }
        table { max-width: 100%; }
        th, td { white-space: nowrap; }
        img, video, svg { max-width: 100%; }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        @media (max-width: 640px) {
            #adminMain {
                width: 100%;
                margin-left: 0;
            }

            #adminMain > .page-content { padding: 12px; }
            .mobile-table table { min-width: 600px; }

            th, td {
                padding: 9px 10px;
                font-size: 12px;
            }
        }

        @media (min-width: 641px) and (max-width: 1023px) {
            #adminMain {
                width: 100%;
                margin-left: 0;
            }
        }

        @media (min-width: 1024px) {
            #adminMain {
                margin-left: 236px;
                width: calc(100% - 236px);
            }

            html.sidebar-collapsed #sidebar {
                transform: translateX(-100%);
                visibility: hidden;
            }

            html.sidebar-collapsed #adminMain {
                margin-left: 0;
                width: 100%;
            }
        }

        .confirm-delete-dialog {
            width: min(100% - 32px, 420px);
            border: 1px solid rgba(220,53,69,.2);
            border-radius: 24px;
            padding: 26px;
            color: var(--text);
            background: var(--surface);
            margin: auto;
        }

        .confirm-delete-dialog::backdrop {
            background: rgba(9,18,14,.68);
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen w-full flex bg-[var(--bg)] text-[var(--text)] font-sans">

@php
    $user = auth()->user();

    $navItems = [
        ['admin.dashboard', 'admin.dashboard', 'fa-chart-pie', 'Dashboard'],
        ['admin.reservations.index', 'admin.reservations.*', 'fa-calendar-check', 'Reservations'],
        ['admin.menu-items.index', 'admin.menu-items.*', 'fa-utensils', 'Menu Items'],
        ['admin.categories.index', 'admin.categories.*', 'fa-layer-group', 'Categories'],
        ['admin.contacts.index', 'admin.contacts.*', 'fa-envelope', 'Contact Messages'],
        ['admin.customers.index', 'admin.customers.*', 'fa-users', 'Customers'],
        ['admin.orders.index', 'admin.orders.*', 'fa-receipt', 'Orders'],
        ['admin.tables.index', 'admin.tables.*', 'fa-chair', 'Tables Management'],
        ['admin.payments.index', 'admin.payments.*', 'fa-credit-card', 'Payments'],
        ['admin.offers.index', 'admin.offers.*', 'fa-tags', 'Offers'],
        ['admin.reviews.index', 'admin.reviews.*', 'fa-comments', 'Feedback Management'],
        ['admin.gallery.index', 'admin.gallery.*', 'fa-images', 'Gallery'],
        ['admin.staff.index', 'admin.staff.*', 'fa-user-tie', 'Staff'],
        ['admin.users.index', 'admin.users.*', 'fa-users-cog', 'User Management'],
        ['admin.roles.index', 'admin.roles.*', 'fa-user-shield', 'Roles & Permissions'],
        ['admin.reports.index', 'admin.reports.index', 'fa-chart-line', 'Reports'],
        ['admin.notifications.index', 'admin.notifications.*', 'fa-bell', 'Notifications'],
        ['admin.settings.index', 'admin.settings.*', 'fa-cog', 'Settings'],
    ];
@endphp

<div id="overlay" onclick="closeSidebar()"
     class="hidden fixed inset-0 z-40 bg-black/60 lg:hidden"></div>

<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-50 w-[236px] max-w-[85vw]
    flex flex-col overflow-y-auto text-white
    -translate-x-full lg:translate-x-0 transition-transform duration-300
    bg-gradient-to-b from-[#101827] via-[#0c1421] to-[#080e18]">

    <div class="flex items-center gap-3 px-4 py-4 border-b border-white/10">
        <span class="grid h-10 w-10 place-items-center border border-gold
            font-display text-2xl text-gold">R</span>

        <div>
            <div class="font-display text-xl tracking-[2px]">ROYAL</div>
            <small class="text-[8px] tracking-[3px] text-gold uppercase">
                Restaurant
            </small>
        </div>

        <button onclick="closeSidebar()" class="ml-auto lg:hidden">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <nav class="p-3 space-y-1">
        <p class="px-2 py-2 text-[9px] uppercase tracking-widest text-slate-500">
            Main Menu
        </p>

        @foreach($navItems as [$routeName, $pattern, $icon, $label])
            @if(Route::has($routeName))
                <a href="{{ route($routeName) }}"
                   onclick="rememberSidebarScroll(); closeSidebar()"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5
                   text-xs font-semibold transition hover:bg-white/10
                   {{ request()->routeIs($pattern)
                        ? 'bg-gold/20 text-white border border-gold/20'
                        : 'text-[#b9c4bb] border border-transparent' }}">

                    <span class="w-5 text-center">
                        <i class="fas {{ $icon }}"></i>
                    </span>

                    <span>{{ $label }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <div class="mt-auto p-3 border-t border-white/10">
        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/10">

            <span class="grid h-9 w-9 place-items-center rounded-lg
                bg-gold text-[#111c18] font-bold">
                {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
            </span>

            <span class="min-w-0">
                <span class="block text-xs font-bold truncate">
                    {{ $user?->name ?? 'Admin' }}
                </span>
                <span class="block text-[10px] text-slate-400 truncate">
                    {{ $user?->email }}
                </span>
            </span>
        </a>

        <a href="{{ url('/') }}" target="_blank"
           class="flex items-center gap-3 p-2 mt-1 text-xs text-slate-300 hover:text-gold">
            <i class="fas fa-globe"></i> Visit Website
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="flex items-center gap-3 p-2 w-full text-xs text-red-300 hover:text-red-400">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</aside>

<main id="adminMain"
    class="min-h-screen min-w-0 w-full flex-1 flex flex-col transition-all duration-300">

    <header class="sticky top-0 z-30 shrink-0 flex items-center justify-between
        gap-3 px-3 sm:px-5 md:px-8 py-3 sm:py-4 border-b
        bg-[var(--surface)] border-[var(--border)]">

        <div class="flex items-center gap-3 min-w-0">
            <button id="sidebarToggle" onclick="toggleSidebar()"
                class="h-10 w-10 shrink-0 rounded-xl bg-[#101827] text-white">
                <i id="sidebarToggleIcon" class="fas fa-bars"></i>
            </button>

            <div class="min-w-0">
                <h2 class="font-extrabold text-base sm:text-2xl truncate">
                    @yield('page-heading', 'Admin Overview')
                </h2>
                <p class="text-[11px] muted truncate">
                    Welcome back, {{ $user?->name ?? 'Admin' }}!
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <button onclick="toggleTheme()"
                class="h-10 w-10 rounded-xl border border-[var(--border)]">
                <i id="themeIcon" class="fas fa-moon"></i>
            </button>

            <span class="hidden sm:block text-xs font-bold">
                {{ now()->format('d M Y') }}
            </span>

            <button onclick="toggleFullscreen()"
                class="h-10 w-10 rounded-xl border border-[var(--border)]">
                <i id="fullscreenIcon" class="fas fa-expand"></i>
            </button>

            <a href="{{ route('profile.edit') }}"
                class="h-10 w-10 grid place-items-center rounded-xl border border-[var(--border)]">
                <i class="fas fa-user"></i>
            </a>
        </div>
    </header>

    <div class="page-content flex-1 min-w-0 w-full p-3 sm:p-5 md:p-8">
        @yield('content')
    </div>

    <footer class="mt-auto shrink-0 w-full px-4 py-5 sm:py-6
        border-t border-[var(--border)]
        text-center text-xs muted">

        © {{ date('Y') }}
        <span class="font-bold text-gold">Royal Restaurant</span>
        . All Rights Reserved.
    </footer>
</main>

<dialog id="confirmDeleteDialog" class="confirm-delete-dialog">
    <div class="flex items-center gap-3">
        <div class="h-12 w-12 grid place-items-center rounded-xl bg-red-100 text-red-600">
            <i class="fas fa-trash-alt"></i>
        </div>

        <div>
            <p class="text-xs font-bold text-red-500">Confirm action</p>
            <h2 id="confirmDeleteTitle" class="font-extrabold text-xl">
                Delete this item?
            </h2>
        </div>
    </div>

    <p class="mt-5 text-sm muted">
        Are you sure you want to delete
        <strong id="confirmDeleteName"></strong>?
        This action cannot be undone.
    </p>

    <div class="flex justify-end gap-3 mt-7">
        <button onclick="closeDeleteDialog()"
            class="rounded-xl border px-4 py-2 text-sm font-bold">
            Cancel
        </button>

        <button onclick="confirmDelete()"
            class="rounded-xl bg-red-600 text-white px-4 py-2 text-sm font-bold">
            Delete
        </button>
    </div>
</dialog>

<script>
    const root = document.documentElement;
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const deleteDialog = document.getElementById('confirmDeleteDialog');
    const savedSidebarScroll = Number(sessionStorage.getItem('royal-sidebar-scroll'));

    let pendingDeleteForm = null;

    if (Number.isFinite(savedSidebarScroll) && savedSidebarScroll >= 0) {
        sidebar.scrollTop = savedSidebarScroll;
    }

    function rememberSidebarScroll() {
        sessionStorage.setItem('royal-sidebar-scroll', String(sidebar.scrollTop));
    }

    function isDesktop() {
        return window.innerWidth >= 1024;
    }

    function toggleSidebar() {
        if (isDesktop()) {
            root.classList.toggle('sidebar-collapsed');

            localStorage.setItem(
                'royal-sidebar',
                root.classList.contains('sidebar-collapsed') ? 'collapsed' : 'open'
            );
        } else {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }
    }

    function closeSidebar() {
        if (!isDesktop()) {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    window.addEventListener('resize', () => {
        if (isDesktop()) closeSidebar();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeSidebar();
    });

    function toggleTheme() {
        const next = root.getAttribute('data-theme') === 'dark'
            ? 'light' : 'dark';

        root.setAttribute('data-theme', next);
        localStorage.setItem('royal-theme-v2', next);
        updateThemeIcon();
    }

    function updateThemeIcon() {
        document.getElementById('themeIcon').className =
            root.getAttribute('data-theme') === 'dark'
                ? 'fas fa-sun' : 'fas fa-moon';
    }

    async function toggleFullscreen() {
        try {
            if (document.fullscreenElement) {
                await document.exitFullscreen();
            } else {
                await document.documentElement.requestFullscreen();
            }
        } catch (error) {
            console.error(error);
        }
    }

    document.addEventListener('fullscreenchange', () => {
        document.getElementById('fullscreenIcon').className =
            document.fullscreenElement
                ? 'fas fa-compress' : 'fas fa-expand';
    });

    document.addEventListener('submit', event => {
        const form = event.target.closest('form[data-confirm-delete]');

        if (!form) return;

        event.preventDefault();
        pendingDeleteForm = form;

        document.getElementById('confirmDeleteName').textContent =
            form.dataset.confirmDelete || 'this item';

        document.getElementById('confirmDeleteTitle').textContent =
            'Delete this item?';

        deleteDialog.showModal();
    });

    function closeDeleteDialog() {
        deleteDialog.close();
        pendingDeleteForm = null;
    }

    function confirmDelete() {
        if (!pendingDeleteForm) return;

        pendingDeleteForm.submit();
        pendingDeleteForm = null;
    }

    deleteDialog.addEventListener('click', event => {
        if (event.target === deleteDialog) closeDeleteDialog();
    });

    updateThemeIcon();
</script>

@stack('scripts')
</body>
</html>
