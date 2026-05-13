<?php
require_once __DIR__ . '/layout.php';
renderAdminHeader('App Settings');
?>

<?php if (isset($_GET['success'])): ?>
<div id="successToast" class="fixed top-6 right-6 z-50 bg-green-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center space-x-3 animate-slide-in">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    <span class="font-semibold">Settings saved successfully</span>
</div>
<script>setTimeout(function(){ var t = document.getElementById('successToast'); if(t) { t.style.opacity = '0'; t.style.transition = 'opacity 0.5s'; setTimeout(function(){ t.remove(); }, 500); } }, 3000);</script>
<style>.animate-slide-in { animation: slideIn 0.4s ease-out; } @keyframes slideIn { from { transform: translateX(100px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }</style>
<?php endif; ?>

<form method="POST" action="/admin/settings" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    <!-- Branding Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-1">Branding</h3>
        <p class="text-sm text-gray-500 mb-6">Customize the appearance of your application.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">App Logo</label>
                <div class="flex items-start space-x-5">
                    <div class="w-24 h-24 rounded-xl border-2 border-dashed border-gray-300 flex items-center justify-center bg-gray-50 overflow-hidden" id="logoPreviewContainer">
                        <?php if (!empty($settings['app_logo'])): ?>
                            <img src="<?= htmlspecialchars($settings['app_logo']) ?>" alt="Logo" class="w-full h-full object-contain" id="logoPreview">
                        <?php else: ?>
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="logoPlaceholder"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <label class="cursor-pointer inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition">
                            Choose Image
                            <input type="file" name="app_logo" accept="image/*" class="hidden" onchange="previewLogo(event)">
                        </label>
                        <p class="text-xs text-gray-400 mt-2">Recommended: 200x200px. PNG, JPG, SVG.</p>
                        <?php if (!empty($settings['app_logo'])): ?>
                            <button type="button" onclick="removeLogo()" class="text-red-500 text-xs font-semibold mt-2 block hover:text-red-700">Remove logo</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">App Title</label>
                <input type="text" name="app_title" value="<?= htmlspecialchars($settings['app_title'] ?? 'AI Chat') ?>" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="AI Chat">
                <p class="text-xs text-gray-400 mt-2">The title displayed in the browser tab and app header.</p>
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-bold text-gray-700 mb-2">Default Chat Model</label>
            <select name="chat_default_model" class="w-full max-w-md p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                <option value="">-- No default --</option>
                <?php foreach ($chatModels as $cm): ?>
                <option value="<?= $cm['id'] ?>" <?= ($settings['chat_default_model'] ?? '') == $cm['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cm['name']) ?> (<?= htmlspecialchars($cm['provider_name']) ?>)</option>
                <?php endforeach; ?>
            </select>
            <p class="text-xs text-gray-400 mt-2">The AI model pre-selected when users open the chat.</p>
        </div>
    </div>

    <!-- Notification Settings -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-1">Notification Settings</h3>
        <p class="text-sm text-gray-500 mb-6">Configure notification preferences for admin activities.</p>

        <div class="space-y-5">
            <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50">
                <div>
                    <label class="font-semibold text-gray-700">Admin Login Alerts</label>
                    <p class="text-sm text-gray-500 mt-1">Receive a notification when an admin logs into the system.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="notify_admin_login" value="1" class="sr-only peer" <?= ($settings['notify_admin_login'] ?? '0') === '1' ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50">
                <div>
                    <label class="font-semibold text-gray-700">User Registration Alerts</label>
                    <p class="text-sm text-gray-500 mt-1">Receive a notification when a new user registers.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="notify_user_registration" value="1" class="sr-only peer" <?= ($settings['notify_user_registration'] ?? '0') === '1' ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <div class="p-4 rounded-xl bg-gray-50">
                <label class="font-semibold text-gray-700 block mb-2">Notification Email</label>
                <p class="text-sm text-gray-500 mb-3">Email address where notifications will be sent.</p>
                <input type="email" name="notification_email" value="<?= htmlspecialchars($settings['notification_email'] ?? '') ?>" class="w-full max-w-md p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white" placeholder="admin@example.com">
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/25 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>Save Settings</span>
        </button>
    </div>
</form>

<script>
function previewLogo(event) {
    var file = event.target.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function(e) {
        var container = document.getElementById('logoPreviewContainer');
        var placeholder = document.getElementById('logoPlaceholder');
        var existing = document.getElementById('logoPreview');
        if (existing) existing.remove();
        if (placeholder) placeholder.style.display = 'none';
        var img = document.createElement('img');
        img.src = e.target.result;
        img.alt = 'Logo Preview';
        img.className = 'w-full h-full object-contain';
        img.id = 'logoPreview';
        container.appendChild(img);
    };
    reader.readAsDataURL(file);
}

function removeLogo() {
    var container = document.getElementById('logoPreviewContainer');
    var existing = document.getElementById('logoPreview');
    if (existing) existing.remove();
    var placeholder = document.getElementById('logoPlaceholder');
    if (placeholder) placeholder.style.display = '';
    var input = document.querySelector('input[name="app_logo"]');
    input.value = '';
    var removeBtn = document.createElement('input');
    removeBtn.type = 'hidden';
    removeBtn.name = 'remove_logo';
    removeBtn.value = '1';
    input.parentElement.appendChild(removeBtn);
}
</script>

<?php renderAdminFooter(); ?>