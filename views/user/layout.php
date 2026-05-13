<?php
function loadUserSettings() {
    static $settings = null;
    if ($settings === null) {
        require_once __DIR__ . '/../../models/SettingsModel.php';
        $sm = new SettingsModel();
        $settings = $sm->getAllSettings();
    }
    return $settings;
}

function renderUserHeader($title) {
    $s = loadUserSettings();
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
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .sidebar { background-color: #1e293b; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        @media (max-width: 767px) {
            .sidebar { position: fixed; left: -280px; top: 0; bottom: 0; width: 280px; z-index: 50; transition: left 0.3s ease; }
            .sidebar.open { left: 0; }
            .sidebar-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 49; display: none; }
            .sidebar-backdrop.show { display: block; }
            .main-content { width: 100%; }
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-gray-800">

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <aside class="sidebar w-64 text-white flex flex-col transition-all duration-300 z-50 shadow-xl" id="sidebar">
        <div class="h-16 flex items-center justify-center border-b border-gray-700 space-x-3 px-4">
            <?php if ($logo): ?>
            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" class="w-8 h-8 object-contain rounded">
            <?php endif; ?>
            <h1 class="text-xl font-bold text-blue-400 truncate"><?= htmlspecialchars(substr($appTitle, 0, 14)) ?></h1>
        </div>
        <div class="px-4 py-4">
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg flex items-center justify-center transition shadow-lg text-sm md:text-base" onclick="toggleSidebar();ajaxNavigate('/chat','New Chat')">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                New Chat
            </button>
        </div>
        <nav class="flex-1 px-4 py-2 space-y-2 overflow-y-auto">
            <a href="/dashboard" data-nav-link class="block px-4 py-2.5 rounded hover:bg-gray-800 transition <?= $_SERVER['REQUEST_URI'] == '/dashboard' ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">Dashboard</a>
            <a href="/dashboard/chat" data-nav-link class="block px-4 py-2.5 rounded hover:bg-gray-800 transition <?= strpos($_SERVER['REQUEST_URI'], '/dashboard/chat') === 0 ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">Chat</a>
            <a href="/dashboard/persona" data-nav-link class="block px-4 py-2.5 rounded hover:bg-gray-800 transition <?= strpos($_SERVER['REQUEST_URI'], '/dashboard/persona') === 0 ? 'bg-gray-800 border-l-4 border-blue-500' : '' ?>">Personas</a>
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="/admin" data-nav-link class="block px-4 py-2.5 rounded hover:bg-blue-600 transition text-blue-400 font-semibold">Admin Panel</a>
            <?php endif; ?>
            <div class="mt-8 mb-2"><h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider px-4">Recent Chats</h3></div>
            <div id="recentChatsContainer" class="space-y-0.5"><span class="px-4 text-xs text-gray-600">Loading...</span></div>
        </nav>
        <div class="p-4 border-t border-gray-700">
            <div class="text-sm text-gray-300 mb-3 px-2"><?= htmlspecialchars($_SESSION['user_name']) ?></div>
            <a href="/auth/logout" class="block w-full text-center px-4 py-2 bg-gray-800 text-gray-300 hover:bg-red-500 hover:text-white rounded transition text-sm font-semibold">Logout</a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-white md:rounded-l-3xl md:shadow-2xl z-10 md:border-l border-gray-200 main-content">
        <header class="h-14 md:h-16 flex items-center justify-between px-4 md:px-8 border-b border-gray-100 shrink-0 bg-white">
            <div class="flex items-center space-x-3">
                <button class="md:hidden text-gray-600 hover:text-gray-900 p-1" onclick="toggleSidebar()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h2 class="text-lg md:text-xl font-bold text-gray-800 truncate"><?= htmlspecialchars($title) ?></h2>
            </div>
            <div class="flex items-center space-x-2 md:space-x-4">
                <a href="/setup" class="text-xs md:text-sm text-gray-500 hover:text-blue-600 hidden md:inline">Change Folder</a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto relative" id="main-content">
<?php
}

function renderUserFooter() {
?>
        </div>
    </main>

    <div id="loadingModal" class="fixed inset-0 bg-black/40 z-50 hidden flex items-center justify-center backdrop-blur-sm transition-all duration-300">
        <div class="bg-white p-6 rounded-2xl shadow-2xl flex flex-col items-center transform scale-95 transition-transform duration-300">
            <div class="w-12 h-12 border-4 border-blue-100 border-t-blue-600 rounded-full animate-spin"></div>
            <p class="mt-4 text-gray-700 font-semibold tracking-wide">Please wait...</p>
        </div>
    </div>

    <script src="/assets/js/ajaxnav.js"></script>
    <script>
        var PENDING_KEY = 'aichat_pending';
        $(document).ready(function() {
            $('#main-content').hide().fadeIn(400);
            checkAndResumePending();
        });

        function toggleSidebar() {
            var s = document.getElementById('sidebar'); var b = document.getElementById('sidebarBackdrop');
            s.classList.toggle('open'); b.classList.toggle('show');
        }
        function mobileCloseSidebar() { if (window.innerWidth < 768) toggleSidebar(); }

        var DB_NAME = 'aichat_storage'; var DB_VERSION = 1;
        function openDB() {
            return new Promise(function(resolve, reject) {
                var req = indexedDB.open(DB_NAME, DB_VERSION);
                req.onupgradeneeded = function(e) { e.target.result.createObjectStore('directories', {keyPath: 'id'}); };
                req.onsuccess = function(e) { resolve(e.target.result); };
                req.onerror = function(e) { reject(e.target.error); };
            });
        }
        async function getDirHandle() {
            try {
                var db = await openDB(); var tx = db.transaction('directories', 'readonly');
                var store = tx.objectStore('directories'); var req = store.get('chat_folder');
                var record = await new Promise(function(resolve) { req.onsuccess = function() { resolve(req.result); }; req.onerror = function() { resolve(null); }; });
                if (!record || !record.handle) { window.location.href = '/setup'; return null; }
                var ok = await record.handle.queryPermission({mode: 'readwrite'});
                if (ok !== 'granted') { window.location.href = '/setup'; return null; }
                return record.handle;
            } catch(e) { window.location.href = '/setup'; return null; }
        }

        window.renderRecentChats = async function() {
            var container = document.getElementById('recentChatsContainer');
            if (!container) return;

            var pending = getPending();
            var pendingHtml = '';
            if (pending) {
                pendingHtml = '<div class="px-4 py-2 mb-2 mx-2 bg-blue-900/30 rounded flex items-center space-x-2"><div class="w-3 h-3 border-2 border-blue-300 border-t-transparent rounded-full animate-spin"></div><span class="text-xs text-blue-300">Processing chat...</span></div>';
            }

            try {
                var handle = await getDirHandle(); if (!handle) return;
                var files = [];
                for await (var [name, fileHandle] of handle.entries()) {
                    if (name.endsWith('.json') && name.startsWith('chat_')) files.push({name: name, handle: fileHandle});
                }
                files.sort(function(a, b) { return b.name.localeCompare(a.name); }); files = files.slice(0, 30);
                var html = '';
                for (var i = 0; i < files.length; i++) {
                    var dn = files[i].name.replace('chat_', '').replace('.json', '').replace(/_\d+$/, '');
                    try { var f = await files[i].handle.getFile(); var c = JSON.parse(await f.text()); dn = c.title || dn; } catch(e) {}
                    var displayTitle = (dn || 'Untitled').substring(0, 40);
                    var fname = files[i].name.replace(/'/g, "\\'");
                    html += '<div class="group flex items-center px-4 py-1.5 hover:bg-gray-800 rounded transition">' +
                        '<a href="javascript:void(0)" onclick="if(window.handleNav)window.handleNav(null,\'' + fname + '\');mobileCloseSidebar()" class="flex-1 text-sm text-gray-400 group-hover:text-white truncate transition" title="' + displayTitle.replace(/"/g,'&quot;') + '">' + displayTitle + '</a>' +
                        '<button title="Rename" class="hidden group-hover:inline text-gray-500 hover:text-blue-400 px-1" onclick="event.stopPropagation();renameChat(\'' + fname + '\',this)"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></button>' +
                        '<button title="Delete" class="hidden group-hover:inline text-gray-500 hover:text-red-400 px-1" onclick="event.stopPropagation();deleteChat(\'' + fname + '\')"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>' +
                        '</div>';
                }
                if (!html && !pending) html = '<span class="px-4 text-xs text-gray-600">No conversations yet</span>';
                container.innerHTML = pendingHtml + html;
            } catch(e) { container.innerHTML = '<span class="px-4 text-xs text-gray-600">Unable to load</span>'; }
        };

        window.renameChat = async function(filename, btn) {
            try { var handle = await getDirHandle(); if (!handle) return;
                var fh = await handle.getFileHandle(filename); var file = await fh.getFile();
                var convo = JSON.parse(await file.text());
                var newTitle = prompt('Rename chat:', convo.title || 'Untitled');
                if (newTitle && newTitle.trim()) { convo.title = newTitle.trim();
                    var w = await fh.createWritable(); await w.write(JSON.stringify(convo, null, 2)); await w.close();
                    if (window.renderRecentChats) window.renderRecentChats();
                }
            } catch(e) {}
        };

        window.deleteChat = async function(filename) {
            if (!confirm('Delete this chat permanently?')) return;
            try { var handle = await getDirHandle(); if (!handle) return;
                await handle.removeEntry(filename);
                if (window.renderRecentChats) window.renderRecentChats();
            } catch(e) {}
        };

        function getPending() {
            try { return JSON.parse(localStorage.getItem(PENDING_KEY)); } catch(e) { return null; }
        }
        function setPending(data) { localStorage.setItem(PENDING_KEY, JSON.stringify(data)); }
        function clearPending() { localStorage.removeItem(PENDING_KEY); if (window.renderRecentChats) window.renderRecentChats(); }

        function requestNotificationPermission() {
            if (!('Notification' in window)) return;
            if (Notification.permission === 'default') Notification.requestPermission();
        }

        function notifyCompletion(convoTitle) {
            if (!('Notification' in window) || Notification.permission !== 'granted') return;
            var n = new Notification('Chat Complete', {
                body: 'Your chat \'' + convoTitle + '\' has finished. Click to view.',
                icon: document.querySelector('link[rel="icon"]') ? document.querySelector('link[rel="icon"]').href : '',
                tag: 'chat-complete'
            });
            n.onclick = function() { window.focus(); window.location.href = '/chat'; n.close(); };
        }

        async function checkAndResumePending() {
            var pending = getPending();
            if (!pending) return;
            try {
                var resp = await fetch('/chat/send', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: new URLSearchParams({
                        csrf_token: pending.csrfToken,
                        model_id: pending.modelId,
                        message: pending.message,
                        history: JSON.stringify(pending.history || []),
                        persona_id: pending.personaId || 0
                    }).toString()
                });
                var data = await resp.json();
                clearPending();
                if (data.success) {
                    pending.history.push({role: 'user', content: pending.message, time: new Date().toISOString()});
                    pending.history.push({role: 'assistant', content: data.reply, images: data.images || [], promptTokens: data.promptTokens, completionTokens: data.completionTokens, totalTokens: data.totalTokens, time: new Date().toISOString()});
                    if (pending.conversationFile) {
                        var handle = await getDirHandle();
                        if (handle) {
                            var convo = {
                                title: pending.message ? pending.message.substring(0, 40) : 'Chat',
                                modelId: pending.modelId, modelName: data.modelName || '',
                                providerName: data.providerName || '', personaId: pending.personaId || 0,
                                updatedAt: new Date().toISOString(), messages: pending.history
                            };
                            var fh = await handle.getFileHandle(pending.conversationFile, {create: true});
                            var w = await fh.createWritable(); await w.write(JSON.stringify(convo, null, 2)); await w.close();
                        }
                    }
                    notifyCompletion(pending.message ? pending.message.substring(0, 30) : 'Chat');
                } else {
                    notifyCompletion('Chat failed: ' + (data.message || 'unknown error'));
                }
            } catch(e) { clearPending(); notifyCompletion('Chat failed'); }
        }

        window.handleNav = function(event, conversationName) {
            var pending = getPending();
            if (!pending) {
                if (conversationName && window.loadConversation) window.loadConversation(conversationName);
                return true;
            }
            if (event) event.preventDefault();
            var msg = 'A chat is still processing. What would you like to do?';
            var stay = confirm(msg + '\n\nClick OK to stay on this page, or Cancel to let it run in the background.');
            if (stay) return false;
            if (window.saveToFile) {
                try { window.saveToFile(); } catch(e) {}
            }
            if (conversationName && window.loadConversation) window.loadConversation(conversationName);
            window.location.href = event ? event.target.closest('a[href]').getAttribute('href') : '/chat';
        };

        document.addEventListener('click', function(e) {
            var link = e.target.closest('a[data-nav-link]');
            if (!link) return;
            e.preventDefault();
            var href = link.getAttribute('href');
            var pending = getPending();
            if (pending) {
                var msg = 'A chat is still processing.\n\nOK — Stay on this page\nCancel — Run in background and go to ' + href;
                if (confirm(msg)) return;
            }
            mobileCloseSidebar();
            ajaxNavigate(href, link.textContent.trim());
        });

        requestNotificationPermission();
        $(document).ready(function() { if (typeof window.renderRecentChats === 'function') window.renderRecentChats(); });
    </script>
</body>
</html>
<?php
}
?>