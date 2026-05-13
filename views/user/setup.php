<?php
require_once __DIR__ . '/../../models/SettingsModel.php';
$sm = new SettingsModel();
$s = $sm->getAllSettings();
$appTitle = $s['app_title'] ?? 'AI Chat';
$logo = $s['app_logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Setup - <?= htmlspecialchars($appTitle) ?></title>
    <?php if ($logo): ?>
    <link rel="icon" href="<?= htmlspecialchars($logo) ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-900 flex items-center justify-center h-screen px-4">
    <div class="bg-gray-800 p-6 md:p-10 rounded-2xl shadow-2xl w-full max-w-lg text-center">
        <?php if ($logo): ?>
        <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" class="w-16 h-16 object-contain rounded-xl mx-auto mb-6">
        <?php endif; ?>
        <h2 class="text-xl md:text-2xl font-bold text-white mb-2">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
        <p class="text-gray-400 mb-8">Select a folder to store your chat history. Each conversation will be saved as a file.</p>

        <div id="folderInfo" class="text-gray-500 text-sm mb-6 hidden">
            <span id="folderPath" class="text-blue-400 font-semibold"></span>
        </div>

        <button id="pickFolderBtn" onclick="pickFolder()" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/25 w-full mb-4">
            Select Storage Folder
        </button>

        <button id="restoreBtn" onclick="restoreFolder()" class="bg-gray-700 text-gray-300 px-8 py-3 rounded-xl font-semibold hover:bg-gray-600 transition w-full mb-3 hidden">
            Restore Previous Folder
        </button>

        <p id="errMsg" class="text-red-400 text-sm mt-3 hidden"></p>
    </div>

    <script>
    const DB_NAME = 'aichat_storage';
    const DB_VERSION = 1;
    const STORE_NAME = 'directories';

    function openDB() {
        return new Promise(function(resolve, reject) {
            var req = indexedDB.open(DB_NAME, DB_VERSION);
            req.onupgradeneeded = function(e) {
                e.target.result.createObjectStore(STORE_NAME, {keyPath: 'id'});
            };
            req.onsuccess = function(e) { resolve(e.target.result); };
            req.onerror = function(e) { reject(e.target.error); };
        });
    }

    async function checkStoredHandle() {
        try {
            var db = await openDB();
            var tx = db.transaction(STORE_NAME, 'readonly');
            var store = tx.objectStore(STORE_NAME);
            var getReq = store.get('chat_folder');
            return new Promise(function(resolve) {
                getReq.onsuccess = function() {
                    if (getReq.result && getReq.result.handle) {
                        document.getElementById('restoreBtn').classList.remove('hidden');
                        resolve(getReq.result.handle);
                    } else {
                        resolve(null);
                    }
                };
                getReq.onerror = function() { resolve(null); };
            });
        } catch(e) {
            return null;
        }
    }

    async function restoreFolder() {
        try {
            var db = await openDB();
            var tx = db.transaction(STORE_NAME, 'readonly');
            var store = tx.objectStore(STORE_NAME);
            var getReq = store.get('chat_folder');
            var record = await new Promise(function(resolve) { getReq.onsuccess = function() { resolve(getReq.result); }; });
            if (!record || !record.handle) return;

            var ok = await record.handle.requestPermission({mode: 'readwrite'});
            if (ok !== 'granted') {
                showError('Permission denied. Please select a folder again.');
                return;
            }

            await storeHandle(record.handle);
            window.location.href = record.handle._lastPage || '/chat';
        } catch(e) {
            showError('Could not restore folder: ' + e.message);
        }
    }

    async function pickFolder() {
        try {
            var handle = await window.showDirectoryPicker({mode: 'readwrite'});
            handle._lastPage = '/chat';
            await storeHandle(handle);
            window.location.href = '/chat';
        } catch(e) {
            if (e.name !== 'AbortError') {
                showError('Error: ' + e.message);
            }
        }
    }

    async function storeHandle(handle) {
        var db = await openDB();
        var tx = db.transaction(STORE_NAME, 'readwrite');
        var store = tx.objectStore(STORE_NAME);
        store.put({id: 'chat_folder', handle: handle, storedAt: Date.now()});
        return new Promise(function(resolve) { tx.oncomplete = resolve; });
    }

    function showError(msg) {
        var el = document.getElementById('errMsg');
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    checkStoredHandle();
    </script>
</body>
</html>