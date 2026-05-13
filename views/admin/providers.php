<?php
require_once __DIR__ . '/layout.php';
renderAdminHeader('AI Providers & Models');
?>

<?php
$msgLabels = [
    'provider_added'        => ['Provider added successfully', 'green'],
    'provider_added_models' => ['Provider added — models auto-detected and saved', 'green'],
    'provider_added_no_models' => ['Provider added — no models found (use Pull Models button)', 'yellow'],
    'provider_deleted'      => ['Provider deleted', 'red'],
    'provider_activated'    => ['Provider activated — models pulled successfully', 'green'],
    'model_added'           => ['Model added successfully', 'green'],
    'model_deleted'         => ['Model deleted', 'red'],
    'models_pulled'         => ['Models added successfully', 'green'],
];
$isGeminiError = strpos($msg, 'gemini_error:') === 0;
if ($isGeminiError):
    $errorMsg = urldecode(substr($msg, 14));
?>
<div id="successToast" class="fixed top-4 right-4 md:top-6 md:right-6 z-50 bg-red-500 text-white px-4 md:px-6 py-3 md:py-4 rounded-xl shadow-lg flex items-center space-x-2 md:space-x-3 animate-slide-in max-w-[90vw] md:max-w-md">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    <span class="font-semibold text-sm md:text-base"><?= htmlspecialchars($errorMsg) ?></span>
</div>
<?php elseif (!empty($msg) && isset($msgLabels[$msg])):
    [$text, $color] = $msgLabels[$msg];
?>
<div id="successToast" class="fixed top-4 right-4 md:top-6 md:right-6 z-50 bg-<?= $color ?>-500 text-white px-4 md:px-6 py-3 md:py-4 rounded-xl shadow-lg flex items-center space-x-2 md:space-x-3 animate-slide-in max-w-[90vw] md:max-w-md">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    <span class="font-semibold"><?= htmlspecialchars($text) ?></span>
</div>
<?php endif; ?>
<?php if (!empty($msg)): ?>
<script>setTimeout(function(){ var t = document.getElementById('successToast'); if(t) { t.style.opacity = '0'; t.style.transition = 'opacity 0.5s'; setTimeout(function(){ t.remove(); }, 500); } }, 4000);</script>
<style>.animate-slide-in { animation: slideIn 0.4s ease-out; } @keyframes slideIn { from { transform: translateX(100px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }</style>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-8">
    <!-- Providers Column -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Providers</h3>
            <button onclick="toggleProviderModal()" class="bg-blue-600 text-white px-3 py-1.5 text-sm rounded-lg font-semibold hover:bg-blue-700 transition flex items-center shadow">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Provider
            </button>
        </div>
        <div class="p-6">
            <?php if (empty($providers)): ?>
            <div class="text-center py-8 text-gray-400">No providers added yet.</div>
            <?php else: ?>
            <div class="space-y-3">
            <?php foreach ($providers as $p): ?>
                <?php $isBuiltin = !empty($p['is_builtin']); $isActive = $p['status'] === 'active'; ?>
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 <?= !$isActive ? 'border-dashed border-2' : '' ?>">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2">
                            <p class="font-semibold text-gray-800"><?= htmlspecialchars($p['name']) ?></p>
                            <?php if ($isBuiltin): ?>
                            <span class="text-xs px-2 py-0.5 rounded bg-purple-100 text-purple-700 font-medium">built-in</span>
                            <?php endif; ?>
                            <span class="text-xs px-2 py-0.5 rounded font-medium <?= $isActive ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500' ?>">
                                <?= $isActive ? 'active' : 'inactive' ?>
                            </span>
                        </div>
                        <form method="POST" action="/admin/providers" onsubmit="return confirm('Delete provider \'<?= htmlspecialchars(addslashes($p['name'])) ?>\' and all its models?')" class="inline">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <input type="hidden" name="action_type" value="delete_provider">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold">Delete</button>
                        </form>
                    </div>

                    <?php if (!$isActive): ?>
                    <form method="POST" action="/admin/providers" class="mt-3">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="action_type" value="activate_provider">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <div class="flex items-center space-x-2">
                            <input type="password" name="api_key" class="flex-1 p-2 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white" placeholder="Enter API key to activate..." required>
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 text-sm rounded-lg font-semibold hover:bg-green-700 transition shadow">Activate & Pull Models</button>
                        </div>
                    </form>
                    <?php else: ?>
                    <p class="text-xs text-gray-400 mb-2"><?= htmlspecialchars($p['base_url']) ?></p>
                    <button type="button" onclick="pullModels(<?= $p['id'] ?>)" class="text-blue-600 hover:text-blue-800 text-xs font-semibold underline">Pull Models from API</button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Models Column -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Models</h3>
            <?php if (!empty($providers)): ?>
            <button onclick="toggleModelModal()" class="bg-green-600 text-white px-3 py-1.5 text-sm rounded-lg font-semibold hover:bg-green-700 transition flex items-center shadow">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Model
            </button>
            <?php endif; ?>
        </div>
        <div class="p-6">
            <?php if (empty($models)): ?>
            <div class="text-center py-8 text-gray-400">No models available. Activate a provider or add a custom model.</div>
            <?php else: ?>
            <div class="space-y-3">
            <?php foreach ($models as $m): ?>
                <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <div>
                        <div class="flex items-center space-x-2">
                            <p class="font-semibold text-gray-800"><?= htmlspecialchars($m['name']) ?></p>
                            <span class="text-xs px-2 py-0.5 rounded bg-blue-100 text-blue-700 font-medium"><?= htmlspecialchars($m['provider_name']) ?></span>
                            <?php if ($m['is_custom']): ?>
                            <span class="text-xs px-2 py-0.5 rounded bg-amber-100 text-amber-700 font-medium">custom</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">ID: <?= htmlspecialchars($m['model_id']) ?></p>
                    </div>
                    <form method="POST" action="/admin/providers" onsubmit="return confirm('Delete model \'<?= htmlspecialchars(addslashes($m['name'])) ?>\'?')">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="action_type" value="delete_model">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Provider Modal -->
<div id="providerModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-[95vw] max-w-md transform scale-95 transition-transform duration-300 overflow-hidden mx-2">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-base md:text-lg font-bold text-gray-800">Add Custom Provider</h3>
            <button onclick="toggleProviderModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form method="POST" action="/admin/providers" class="p-4 md:p-6">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <input type="hidden" name="action_type" value="add_provider">
            <div class="mb-3 md:mb-4">
                <label class="block text-xs md:text-sm font-bold text-gray-700 mb-1.5 md:mb-2">Provider Name</label>
                <input type="text" name="name" class="w-full p-2.5 md:p-3 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="OpenAI" required>
            </div>
            <div class="mb-3 md:mb-4">
                <label class="block text-xs md:text-sm font-bold text-gray-700 mb-1.5 md:mb-2">Base URL</label>
                <input type="text" name="base_url" class="w-full p-2.5 md:p-3 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="https://api.openai.com/v1" required>
            </div>
            <div class="mb-5 md:mb-6">
                <label class="block text-xs md:text-sm font-bold text-gray-700 mb-1.5 md:mb-2">API Key</label>
                <input type="password" name="api_key" class="w-full p-2.5 md:p-3 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="sk-..." required>
            </div>
            <div class="flex justify-end space-x-2 md:space-x-3">
                <button type="button" onclick="toggleProviderModal()" class="px-4 md:px-5 py-2 text-sm text-gray-600 hover:text-gray-800 font-semibold">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-4 md:px-5 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition shadow">Save Provider</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Model Modal -->
<div id="modelModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-[95vw] max-w-md transform scale-95 transition-transform duration-300 overflow-hidden mx-2">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-base md:text-lg font-bold text-gray-800">Add Custom Model</h3>
            <button onclick="toggleModelModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form method="POST" action="/admin/providers" class="p-4 md:p-6">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <input type="hidden" name="action_type" value="add_model">
            <div class="mb-3 md:mb-4">
                <label class="block text-xs md:text-sm font-bold text-gray-700 mb-1.5 md:mb-2">Provider</label>
                <select name="provider_id" class="w-full p-2.5 md:p-3 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                    <option value="">-- Select Provider --</option>
                    <?php foreach ($providers as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3 md:mb-4">
                <label class="block text-xs md:text-sm font-bold text-gray-700 mb-1.5 md:mb-2">Model Display Name</label>
                <input type="text" name="name" class="w-full p-2.5 md:p-3 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="GPT-4o" required>
            </div>
            <div class="mb-3 md:mb-4">
                <label class="block text-xs md:text-sm font-bold text-gray-700 mb-1.5 md:mb-2">Model ID</label>
                <input type="text" name="model_id" class="w-full p-2.5 md:p-3 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="gpt-4o" required>
                <p class="text-[10px] md:text-xs text-gray-400 mt-1">The identifier used in API calls.</p>
            </div>
            <div class="mb-5 md:mb-6">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_custom" value="1" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-xs md:text-sm font-bold text-gray-700">Custom / Fine-tuned model</span>
                </label>
            </div>
            <div class="flex justify-end space-x-2 md:space-x-3">
                <button type="button" onclick="toggleModelModal()" class="px-4 md:px-5 py-2 text-sm text-gray-600 hover:text-gray-800 font-semibold">Cancel</button>
                <button type="submit" class="bg-green-600 text-white px-4 md:px-5 py-2 rounded-lg text-sm font-semibold hover:bg-green-700 transition shadow">Save Model</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleProviderModal() {
    var m = document.getElementById('providerModal');
    var card = m.querySelector('.bg-white');
    if (m.classList.contains('hidden')) {
        m.classList.remove('hidden');
        setTimeout(function() { card.classList.remove('scale-95'); card.classList.add('scale-100'); }, 10);
    } else {
        card.classList.remove('scale-100'); card.classList.add('scale-95');
        setTimeout(function() { m.classList.add('hidden'); }, 200);
    }
}

function toggleModelModal() {
    var m = document.getElementById('modelModal');
    var card = m.querySelector('.bg-white');
    if (m.classList.contains('hidden')) {
        m.classList.remove('hidden');
        setTimeout(function() { card.classList.remove('scale-95'); card.classList.add('scale-100'); }, 10);
    } else {
        card.classList.remove('scale-100'); card.classList.add('scale-95');
        setTimeout(function() { m.classList.add('hidden'); }, 200);
    }
}
</script>

<?php renderAdminFooter(); ?>

<!-- Pull Models Selection Modal -->
<div id="pullModelsModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-[95vw] max-w-lg max-h-[85vh] flex flex-col overflow-hidden mx-2">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 shrink-0">
            <h3 class="text-base md:text-lg font-bold text-gray-800">Available Models — <span id="pullProviderName"></span></h3>
            <button onclick="closePullModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="overflow-y-auto flex-1 p-4 md:p-6">
            <div id="pullModelsList" class="space-y-2"></div>
            <div id="pullModelsLoader" class="text-center py-8 text-gray-400 hidden">
                <div class="w-10 h-10 border-4 border-blue-100 border-t-blue-600 rounded-full animate-spin mx-auto mb-3"></div>
                <p class="text-sm font-semibold">Fetching models from provider...</p>
            </div>
            <div id="pullModelsError" class="text-center py-8 text-red-500 hidden">
                <p class="text-sm font-semibold" id="pullModelsErrorText"></p>
            </div>
        </div>
        <div class="px-4 md:px-6 py-3 border-t border-gray-100 bg-gray-50 flex justify-between items-center shrink-0">
            <button type="button" onclick="toggleAllModels()" class="text-xs text-blue-600 hover:text-blue-800 font-semibold">Select / Deselect All</button>
            <div class="flex space-x-2">
                <button type="button" onclick="closePullModal()" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800 font-semibold">Cancel</button>
                <button type="button" onclick="submitSelectedModels()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition shadow">Add Selected Models</button>
            </div>
        </div>
    </div>
</div>

<form id="bulkAddForm" method="POST" action="/admin/providers" class="hidden">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <input type="hidden" name="action_type" value="bulk_add_models">
    <input type="hidden" name="provider_id" id="bulkProviderId">
    <div id="bulkModelInputs"></div>
</form>

<script>
var currentPullProviderId = 0;

function pullModels(providerId) {
    currentPullProviderId = providerId;
    var modal = document.getElementById('pullModelsModal');
    var list = document.getElementById('pullModelsList');
    var loader = document.getElementById('pullModelsLoader');
    var error = document.getElementById('pullModelsError');

    modal.classList.remove('hidden');
    list.innerHTML = '';
    loader.classList.remove('hidden');
    error.classList.add('hidden');

    fetch('/admin/pullProviderModels?id=' + providerId)
        .then(function(r) { return r.json(); })
        .then(function(res) {
            loader.classList.add('hidden');
            if (!res.success) {
                error.classList.remove('hidden');
                document.getElementById('pullModelsErrorText').textContent = res.message;
                return;
            }
            document.getElementById('pullProviderName').textContent = res.provider_name;

            if (!res.data || !res.data.length) {
                list.innerHTML = '<p class="text-center text-gray-500 py-4">No models found from this provider.</p>';
                return;
            }

            var html = '';
            for (var i = 0; i < res.data.length; i++) {
                var m = res.data[i];
                var safeId = m.model_id.replace(/[^a-zA-Z0-9_-]/g, '_');
                html += '<label class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 border border-gray-100 hover:bg-gray-100 cursor-pointer transition">';
                html += '<input type="checkbox" value="' + m.model_id.replace(/"/g, '&quot;') + '" class="pull-model-checkbox w-4 h-4 text-blue-600 rounded focus:ring-blue-500" data-name="' + m.name.replace(/"/g, '&quot;') + '">';
                html += '<div><p class="text-sm font-semibold text-gray-800">' + m.name + '</p><p class="text-xs text-gray-500">' + m.model_id + '</p></div>';
                html += '</label>';
            }
            list.innerHTML = html;
        })
        .catch(function() {
            loader.classList.add('hidden');
            error.classList.remove('hidden');
            document.getElementById('pullModelsErrorText').textContent = 'Network error while fetching models.';
        });
}

function closePullModal() {
    document.getElementById('pullModelsModal').classList.add('hidden');
}

function toggleAllModels() {
    var boxes = document.querySelectorAll('.pull-model-checkbox');
    if (!boxes.length) return;
    var allChecked = true;
    for (var i = 0; i < boxes.length; i++) {
        if (!boxes[i].checked) { allChecked = false; break; }
    }
    for (var i = 0; i < boxes.length; i++) {
        boxes[i].checked = !allChecked;
    }
}

function submitSelectedModels() {
    var boxes = document.querySelectorAll('.pull-model-checkbox:checked');
    if (!boxes.length) {
        alert('Please select at least one model to add.');
        return;
    }

    document.getElementById('bulkProviderId').value = currentPullProviderId;
    var container = document.getElementById('bulkModelInputs');
    container.innerHTML = '';

    for (var i = 0; i < boxes.length; i++) {
        var val = boxes[i].value;

        var idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'model_ids[]';
        idInput.value = val;
        container.appendChild(idInput);

        var nameField = document.createElement('input');
        nameField.type = 'hidden';
        nameField.name = 'model_name_' + encodeURIComponent(val);
        nameField.value = boxes[i].getAttribute('data-name') || val;
        container.appendChild(nameField);
    }
    document.getElementById('bulkAddForm').submit();
}

document.getElementById('pullModelsModal').addEventListener('click', function(e) {
    if (e.target === this) closePullModal();
});
</script>