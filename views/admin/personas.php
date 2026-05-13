<?php
require_once __DIR__ . '/layout.php';
renderAdminHeader('Personas');
$msgMap = [
    'persona_added' => 'Persona created successfully.',
    'persona_updated' => 'Persona updated successfully.',
    'persona_deleted' => 'Persona deleted successfully.',
    'persona_assigned' => 'Persona assigned to user.',
    'persona_unassigned' => 'Persona unassigned from user.',
];
if ($msg && isset($msgMap[$msg])): ?>
<div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm"><?= htmlspecialchars($msgMap[$msg]) ?></div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-800">All Personas</h3>
        <button onclick="openPersonaModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center shadow">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Persona
        </button>
    </div>

    <?php if (empty($personas)): ?>
    <div class="p-12 text-center text-gray-400">
        <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
        <p class="text-lg font-semibold">No personas created yet</p>
        <p class="text-sm mt-1">Create a persona to define custom AI behavior with system prompts.</p>
    </div>
    <?php else: ?>
    <div class="divide-y divide-gray-100">
        <?php foreach ($personas as $p): ?>
        <div class="p-5 hover:bg-gray-50 transition">
            <div class="flex items-start justify-between">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-blue-500 flex items-center justify-center text-white font-bold shadow-sm"><?= strtoupper(substr($p['name'], 0, 1)) ?></div>
                        <div>
                            <h4 class="font-bold text-gray-800"><?= htmlspecialchars($p['name']) ?></h4>
                            <span class="text-xs text-blue-600 font-semibold bg-blue-50 px-2 py-0.5 rounded-full"><?= htmlspecialchars($p['model_name']) ?></span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 line-clamp-2 mb-3 ml-13 pl-13"><?= htmlspecialchars($p['system_prompt']) ?></p>

                    <?php $assigned = $p['assigned_users'] ?? []; ?>
                    <?php if (!empty($assigned)): ?>
                    <div class="ml-13 flex flex-wrap gap-1.5 mb-2">
                        <span class="text-[10px] text-gray-400 font-semibold uppercase self-center mr-1">Assigned:</span>
                        <?php foreach ($assigned as $au): ?>
                        <span class="inline-flex items-center text-[11px] bg-purple-50 text-purple-700 px-2 py-0.5 rounded-full">
                            <?= htmlspecialchars($au['name']) ?>
                            <?php if ($au['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" action="/admin/personas" class="inline ml-1">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <input type="hidden" name="action_type" value="unassign_persona">
                                <input type="hidden" name="persona_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="user_id" value="<?= $au['id'] ?>">
                                <button type="submit" class="text-purple-400 hover:text-red-500">&times;</button>
                            </form>
                            <?php endif; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="ml-13 mb-2">
                        <span class="text-[10px] text-gray-400 font-semibold uppercase">Available to all users (no specific assignment)</span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="flex items-center space-x-2 shrink-0 ml-4">
                    <button onclick="editPersona(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['name'])) ?>', `<?= htmlspecialchars(addslashes($p['system_prompt'])) ?>`, <?= $p['base_model_id'] ?>)" class="text-gray-400 hover:text-blue-500 p-1.5 rounded-lg hover:bg-blue-50 transition" title="Edit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <button onclick="openAssignModal(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['name'])) ?>')" class="text-gray-400 hover:text-purple-500 p-1.5 rounded-lg hover:bg-purple-50 transition" title="Assign to users">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path></svg>
                    </button>
                    <form method="POST" action="/admin/personas" class="inline" onsubmit="return confirm('Delete persona \'<?= htmlspecialchars(addslashes($p['name'])) ?>\'?')">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="action_type" value="delete_persona">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" class="text-gray-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition" title="Delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Add/Edit Persona Modal -->
<div id="personaModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-[95vw] max-w-lg overflow-hidden mx-2">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-800" id="personaModalTitle">Add Persona</h3>
            <button onclick="closePersonaModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6">
            <form id="personaForm" method="POST" action="/admin/personas">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="action_type" id="personaActionType" value="add_persona">
                <input type="hidden" name="id" id="personaId" value="">
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Name</label>
                    <input type="text" name="name" id="personaName" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="e.g. Code Expert" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Base Model</label>
                    <select name="base_model_id" id="personaBaseModel" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                        <option value="">Select model</option>
                        <?php foreach ($models as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?> (<?= htmlspecialchars($m['provider_name']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">System Prompt</label>
                    <textarea name="system_prompt" id="personaPrompt" rows="5" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-y text-sm" placeholder="You are a helpful assistant..." required></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closePersonaModal()" class="px-5 py-2 text-gray-600 hover:text-gray-800 font-semibold mr-4">Cancel</button>
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-700 transition shadow">Save Persona</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Assign Persona to Users Modal -->
<div id="assignModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-[95vw] max-w-md overflow-hidden mx-2">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-800">Assign "<span id="assignPersonaName"></span>"</h3>
            <button onclick="closeAssignModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6">
            <form method="POST" action="/admin/personas">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="action_type" value="assign_persona">
                <input type="hidden" name="persona_id" id="assignPersonaId" value="">
                <p class="text-sm text-gray-500 mb-4">Assign this persona to a user. Users with no assignments will see all personas.</p>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">User</label>
                    <select name="user_id" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                        <option value="">Select user</option>
                        <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['email']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeAssignModal()" class="px-5 py-2 text-gray-600 hover:text-gray-800 font-semibold mr-4">Cancel</button>
                    <button type="submit" class="bg-purple-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-purple-700 transition shadow">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openPersonaModal() {
    document.getElementById('personaModalTitle').textContent = 'Add Persona';
    document.getElementById('personaActionType').value = 'add_persona';
    document.getElementById('personaId').value = '';
    document.getElementById('personaName').value = '';
    document.getElementById('personaPrompt').value = '';
    document.getElementById('personaBaseModel').value = '';
    document.getElementById('personaModal').classList.remove('hidden');
}

function editPersona(id, name, prompt, baseModelId) {
    document.getElementById('personaModalTitle').textContent = 'Edit Persona';
    document.getElementById('personaActionType').value = 'update_persona';
    document.getElementById('personaId').value = id;
    document.getElementById('personaName').value = name;
    document.getElementById('personaPrompt').value = prompt;
    document.getElementById('personaBaseModel').value = baseModelId;
    document.getElementById('personaModal').classList.remove('hidden');
}

function closePersonaModal() {
    document.getElementById('personaModal').classList.add('hidden');
}

function openAssignModal(personaId, personaName) {
    document.getElementById('assignPersonaId').value = personaId;
    document.getElementById('assignPersonaName').textContent = personaName;
    document.getElementById('assignModal').classList.remove('hidden');
}

function closeAssignModal() {
    document.getElementById('assignModal').classList.add('hidden');
}

document.getElementById('personaModal').addEventListener('click', function(e) {
    if (e.target === this) closePersonaModal();
});
document.getElementById('assignModal').addEventListener('click', function(e) {
    if (e.target === this) closeAssignModal();
});
</script>
<?php renderAdminFooter(); ?>