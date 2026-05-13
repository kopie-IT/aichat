<?php
function loadAppSettings() {
    static $settings = null;
    if ($settings === null) {
        require_once __DIR__ . '/../../models/SettingsModel.php';
        $sm = new SettingsModel();
        $settings = $sm->getAllSettings();
    }
    return $settings;
}

function renderAdminHeader($title) {
    $s = loadAppSettings();
    $appTitle = $s['app_title'] ?? 'AI Chat';
    $logo = $s['app_logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= htmlspecialchars($title) ?> - <?= htmlspecialchars($appTitle) ?></title>
    <?php if ($logo): ?>
    <link rel="icon" href="<?= htmlspecialchars($logo) ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    screens: {
                        'xs': '480px',
                    }
                }
            }
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="/assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar { background-color: #0f172a; }
        ::-webkit-scrollbar { width: 0px; background: transparent; }
        @media (max-width: 767px) {
            .sidebar { position: fixed; left: -280px; top: 0; bottom: 0; width: 280px; z-index: 50; transition: left 0.3s ease; }
            .sidebar.open { left: 0; }
            .sidebar-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 49; display: none; }
            .sidebar-backdrop.show { display: block; }
        }
    </style>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden text-gray-800">

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <aside class="sidebar w-64 text-white flex flex-col transition-all duration-300 z-50 shadow-xl" id="sidebar">
        <div class="h-16 flex items-center justify-center border-b border-gray-800 space-x-3">
            <?php if ($logo): ?>
            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" class="w-8 h-8 object-contain rounded">
            <?php endif; ?>
            <h1 class="text-xl font-bold text-blue-400"><?= htmlspecialchars(substr($appTitle, 0, 14)) ?></h1>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="/admin" data-nav-link class="block px-4 py-3 rounded hover:bg-gray-800 transition <?= $_SERVER['REQUEST_URI'] == '/admin' ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">Dashboard</a>
            <a href="/admin/users" data-nav-link class="block px-4 py-3 rounded hover:bg-gray-800 transition <?= strpos($_SERVER['REQUEST_URI'], '/admin/users') === 0 ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">User Management</a>
            <a href="/admin/providers" data-nav-link class="block px-4 py-3 rounded hover:bg-gray-800 transition <?= strpos($_SERVER['REQUEST_URI'], '/admin/providers') === 0 ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">AI Providers & Models</a>
            <a href="/admin/personas" data-nav-link class="block px-4 py-3 rounded hover:bg-gray-800 transition <?= strpos($_SERVER['REQUEST_URI'], '/admin/personas') === 0 ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">Personas</a>
            <a href="/admin/settings" data-nav-link class="block px-4 py-3 rounded hover:bg-gray-800 transition <?= strpos($_SERVER['REQUEST_URI'], '/admin/settings') === 0 ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">Settings</a>
            <a href="/chat" data-nav-link class="block px-4 py-3 rounded hover:bg-gray-800 transition <?= strpos($_SERVER['REQUEST_URI'], '/chat') === 0 ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">Chat</a>
        </nav>
        <div class="p-4 border-t border-gray-800">
            <a href="/auth/logout" class="block w-full text-center px-4 py-2 bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white rounded transition text-sm font-semibold">Logout</a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-50">
        <header class="bg-white h-14 md:h-16 shadow-sm flex items-center justify-between px-4 md:px-8 z-10">
            <div class="flex items-center space-x-3">
                <button class="md:hidden text-gray-600 hover:text-gray-900 p-1" onclick="toggleSidebar()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h2 class="text-lg md:text-xl font-bold text-gray-800 truncate"><?= htmlspecialchars($title) ?></h2>
            </div>
            <div class="flex items-center space-x-2 md:space-x-4">
                <span class="text-xs md:text-sm font-medium text-gray-600 bg-gray-100 px-2 md:px-3 py-1 rounded-full truncate max-w-[100px] md:max-w-none">Admin: <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 md:p-8 relative" id="main-content">
<?php
}

function renderAdminFooter() {
?>
        </div>
    </main>

    <div id="loadingModal" class="fixed inset-0 bg-black/40 z-50 hidden flex items-center justify-center backdrop-blur-sm transition-all duration-300">
        <div class="bg-white p-6 rounded-2xl shadow-2xl flex flex-col items-center transform scale-95 transition-transform duration-300">
            <div class="w-12 h-12 border-4 border-blue-100 border-t-blue-600 rounded-full animate-spin"></div>
            <p class="mt-4 text-gray-700 font-semibold tracking-wide">Processing...</p>
        </div>
    </div>

    <script src="/assets/js/ajaxnav.js"></script>
    <script>
        document.addEventListener('click', function(e) {
            var link = e.target.closest('a[data-nav-link]');
            if (!link) return;
            e.preventDefault();
            mobileCloseSidebar();
            ajaxNavigate(link.getAttribute('href'), link.textContent.trim());
        });
    </script>
</body>
</html>
<?php
}
?>