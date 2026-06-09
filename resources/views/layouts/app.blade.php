<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>questBoard — Premium Productivity Platform</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            /* Theme: Dark (Default) */
            color-scheme: dark;
            --bg-primary: #0B1220;
            --bg-card: #111A2E;
            --bg-sidebar: #090E1A;
            --accent-primary: #6C5CE7;
            --accent-secondary: #00D2FF;
            --color-success: #00C896;
            --color-warning: #FFB020;
            --text-main: #F8FAFC;
            --text-muted: #94A3B8;
            --border-color: rgba(255, 255, 255, 0.08);
            --shadow-premium: 0 12px 40px rgba(0, 0, 0, 0.45);
            --glass-bg: rgba(17, 26, 46, 0.7);
            --sidebar-width: 260px;
            --scrollbar-thumb: rgba(108, 92, 231, 0.35);
            --btn-close-filter: invert(1) grayscale(1) brightness(2);
        }

        [data-theme="light"] {
            /* Theme: Light */
            color-scheme: light;
            --bg-primary: #F4F6FA;
            --bg-card: #FFFFFF;
            --bg-sidebar: #ECEFF5;
            --accent-primary: #5A4AD1;
            --accent-secondary: #00B4DB;
            --color-success: #00B386;
            --color-warning: #E09618;
            --text-main: #0B1220;
            --text-muted: #64748B;
            --border-color: rgba(0, 0, 0, 0.08);
            --shadow-premium: 0 12px 40px rgba(15, 23, 42, 0.08);
            --glass-bg: rgba(255, 255, 255, 0.7);
            --scrollbar-thumb: rgba(90, 74, 209, 0.35);
            --btn-close-filter: none;
        }

        * {
            box-sizing: border-box;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Muted elements readability fix across both themes */
        .text-muted {
            color: var(--text-muted) !important;
        }

        /* Theme-aware Close Button */
        .btn-close {
            filter: var(--btn-close-filter) !important;
        }

        /* Premium Scrollbars */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--scrollbar-thumb);
            border-radius: 99px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-primary);
        }

        /* Glassmorphism Styles */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-premium);
            border-radius: 16px;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1030;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Main Workspace Offset */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-col: column;
            transition: margin-left 0.3s ease;
        }

        /* Collapsed State on Mobile */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }

        /* Interactive Sidebar Links */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            border-radius: 12px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }
        .sidebar-link i {
            font-size: 1.15rem;
        }
        .sidebar-link:hover, .sidebar-link.active {
            color: var(--text-main);
            background: rgba(108, 92, 231, 0.12);
        }
        .sidebar-link.active {
            background: var(--accent-primary) !important;
            color: #FFFFFF !important;
            box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3);
        }

        /* Navbar Styling */
        .navbar-top {
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        /* Floating action button styling */
        .fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(108, 92, 231, 0.45);
            border: none;
            cursor: pointer;
            z-index: 1040;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }
        .fab:hover {
            transform: rotate(90deg) scale(1.08);
            box-shadow: 0 10px 30px rgba(108, 92, 231, 0.6);
        }
    </style>
</head>
<body>

    <!-- Theme initialization script (prevents white flash) -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('questboard-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <!-- Sidebar Component Placeheld -->
    @include('components.sidebar')

    <!-- Main Wrapper Offset -->
    <div class="main-wrapper d-flex flex-column">
        <!-- Navbar Component Placeheld -->
        @include('components.navbar')

        <!-- Content Area -->
        <main class="flex-grow-1 p-4 lg:p-5">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="py-4 text-center border-top" style="border-color: var(--border-color) !important;">
            <p class="mb-0 text-3xs" style="color: var(--text-muted); font-size: 0.78rem;">
                &copy; 2026 questBoard. Engineered with Laravel & Bootstrap 5. All rights reserved.
            </p>
        </footer>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Global App Functions -->
    <script>
        // Theme switching handler
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('questboard-theme', newTheme);
            
            // Dispatch event for components to adjust if needed (e.g. charts)
            window.dispatchEvent(new Event('themeChanged'));
        }

        // Toggle Sidebar on mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            if(sidebar) {
                sidebar.classList.toggle('show');
            }
        }
    </script>
    
    @yield('scripts')

</body>
</html>
