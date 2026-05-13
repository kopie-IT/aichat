<?php
require_once __DIR__ . '/layout.php';
renderAdminHeader('User Management');
?>
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-800">All Users</h3>
        <button onclick="openAddUserModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center shadow">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add User
        </button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-3 md:px-6 py-3 md:py-4 font-bold text-[11px] md:text-xs">Name</th>
                    <th class="px-3 md:px-6 py-3 md:py-4 font-bold text-[11px] md:text-xs">Email</th>
                    <th class="px-3 md:px-6 py-3 md:py-4 font-bold text-[11px] md:text-xs">Role</th>
                    <th class="px-3 md:px-6 py-3 md:py-4 font-bold text-[11px] md:text-xs">Voice</th>
                    <th class="px-3 md:px-6 py-3 md:py-4 font-bold text-[11px] md:text-xs hidden sm:table-cell">Tokens In</th>
                    <th class="px-3 md:px-6 py-3 md:py-4 font-bold text-[11px] md:text-xs hidden sm:table-cell">Tokens Out</th>
                    <th class="px-3 md:px-6 py-3 md:py-4 font-bold text-[11px] md:text-xs hidden sm:table-cell">Personas</th>
                    <th class="px-3 md:px-6 py-3 md:py-4 font-bold text-[11px] md:text-xs text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($users as $user): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-3 md:px-6 py-3 md:py-4 font-medium text-gray-800 text-sm md:text-base">
                        <a href="/admin/userDetail/<?= $user['id'] ?>" class="font-bold text-blue-600 hover:text-blue-800 hover:underline transition"><?= htmlspecialchars($user['name']) ?></a>
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-gray-600 text-xs md:text-sm"><?= htmlspecialchars($user['email']) ?></td>
                    <td class="px-3 md:px-6 py-3 md:py-4">
                        <span class="px-2 md:px-3 py-0.5 md:py-1 rounded-full text-[10px] md:text-xs font-bold <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700' ?>">
                            <?= htmlspecialchars($user['role']) ?>
                        </span>
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4">
                        <form method="POST" action="/admin/users" class="inline">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <input type="hidden" name="action_type" value="toggle_voice">
                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                            <button type="submit" class="text-[10px] md:text-xs font-bold px-2 py-1 rounded <?= !empty($user['voice_enabled']) ? 'bg-blue-100 text-blue-700 hover:bg-blue-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' ?> transition">
                                <?= !empty($user['voice_enabled']) ? 'On' : 'Off' ?>
                            </button>
                            <input type="hidden" name="voice_enabled" value="<?= !empty($user['voice_enabled']) ? '0' : '1' ?>">
                        </form>
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-gray-600 text-xs md:text-sm hidden sm:table-cell"><?= number_format($user['prompt_tokens_used'] ?? 0) ?></td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-gray-600 text-xs md:text-sm hidden sm:table-cell"><?= number_format($user['completion_tokens_used'] ?? 0) ?></td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-gray-600 text-xs md:text-sm hidden sm:table-cell">
                        <?php $assignedPersonas = $user['assigned_personas'] ?? []; ?>
                        <?php if (empty($assignedPersonas)): ?>
                        <span class="text-[10px] text-gray-400 italic">All (<?= count($allPersonas ?? []) ?>)</span>
                        <?php else: ?>
                        <span class="text-[10px] text-purple-600 font-semibold bg-purple-50 px-2 py-0.5 rounded-full"><?= count($assignedPersonas) ?> assigned</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 md:px-6 py-3 md:py-4 text-right">
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <form method="POST" action="/admin/users" class="inline" onsubmit="return confirm('Delete user \'<?= htmlspecialchars(addslashes($user['name'])) ?>\'?')">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <input type="hidden" name="action_type" value="delete_user">
                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs md:text-sm">Delete</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-[95vw] max-w-md transform scale-95 transition-transform duration-300 overflow-hidden mx-2">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-800">Add New User</h3>
            <button onclick="closeAddUserModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6">
            <form id="addUserForm" method="POST" action="/admin/users">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="action_type" value="add_user">
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Name</label>
                    <input type="text" name="name" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Role</label>
                    <select name="role" class="w-full p-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeAddUserModal()" class="px-5 py-2 text-gray-600 hover:text-gray-800 font-semibold mr-4">Cancel</button>
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-700 transition shadow">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openAddUserModal() {
        $('#addUserModal').removeClass('hidden').find('.bg-white').removeClass('scale-95').addClass('scale-100');
    }
    
    function closeAddUserModal() {
        $('#addUserModal').find('.bg-white').removeClass('scale-100').addClass('scale-95');
        setTimeout(() => $('#addUserModal').addClass('hidden'), 200);
    }
</script>
<?php renderAdminFooter(); ?>
