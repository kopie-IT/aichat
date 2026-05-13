<?php
require_once __DIR__ . '/layout.php';
renderAdminHeader('User Profile: ' . htmlspecialchars($user['name']));
?>

<div class="mb-6 flex items-center space-x-4">
    <a href="/admin/users" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">&larr; Back to Users</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-bold">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($user['name']) ?></h2>
                    <p class="text-sm text-gray-500"><?= htmlspecialchars($user['email']) ?></p>
                    <span class="text-xs px-2 py-0.5 rounded-full font-bold <?= $user['role']==='admin'?'bg-purple-100 text-purple-700':'bg-green-100 text-green-700' ?>"><?= htmlspecialchars($user['role']) ?></span>
                </div>
            </div>
            <div class="border-t border-gray-100 pt-4">
                <h3 class="text-sm font-bold text-gray-500 uppercase mb-3">Token Usage</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-amber-50 rounded-xl p-4">
                        <p class="text-xs text-amber-600 font-bold uppercase">Input Tokens</p>
                        <p class="text-2xl font-extrabold text-amber-900 mt-1"><?= number_format($user['prompt_tokens_used'] ?? 0) ?></p>
                    </div>
                    <div class="bg-purple-50 rounded-xl p-4">
                        <p class="text-xs text-purple-600 font-bold uppercase">Output Tokens</p>
                        <p class="text-2xl font-extrabold text-purple-900 mt-1"><?= number_format($user['completion_tokens_used'] ?? 0) ?></p>
                    </div>
                </div>
                <div class="bg-blue-50 rounded-xl p-4 mt-3 text-center">
                    <p class="text-xs text-blue-600 font-bold uppercase">Total Tokens</p>
                    <p class="text-3xl font-extrabold text-blue-900 mt-1"><?= number_format(($user['prompt_tokens_used'] ?? 0) + ($user['completion_tokens_used'] ?? 0)) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 md:p-6">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-4">Token Usage — Per Hour (Last 48h)</h3>
            <?php if (empty($hourlyTokens)): ?>
            <p class="text-gray-400 text-sm">No token activity recorded yet. Start chatting to see hourly breakdown.</p>
            <?php else: ?>
            <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-3 md:px-4 py-2 font-bold">Hour</th>
                    <th class="px-3 md:px-4 py-2 font-bold text-right">Input</th>
                    <th class="px-3 md:px-4 py-2 font-bold text-right">Output</th>
                    <th class="px-3 md:px-4 py-2 font-bold text-right">Total</th>
                    <th class="px-3 md:px-4 py-2 font-bold hidden md:table-cell">Distribution</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-100">
                    <?php
                    $maxTotal = 0;
                    foreach ($hourlyTokens as $h) { if ($h['total'] > $maxTotal) $maxTotal = $h['total']; }
                    foreach ($hourlyTokens as $h):
                    $barPct = $maxTotal > 0 ? round(($h['total'] / $maxTotal) * 100) : 0;
                    ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-3 md:px-4 py-2 font-medium text-gray-800 whitespace-nowrap text-xs md:text-sm"><?= date('M d H:i', strtotime($h['hour'])) ?></td>
                        <td class="px-3 md:px-4 py-2 text-amber-700 text-right text-xs md:text-sm"><?= number_format($h['prompt_tokens']) ?></td>
                        <td class="px-3 md:px-4 py-2 text-purple-700 text-right text-xs md:text-sm"><?= number_format($h['completion_tokens']) ?></td>
                        <td class="px-3 md:px-4 py-2 font-bold text-gray-800 text-right text-xs md:text-sm"><?= number_format($h['total']) ?></td>
                        <td class="px-3 md:px-4 py-2 hidden md:table-cell">
                            <div class="flex items-center space-x-2">
                                <div class="flex-1 bg-gray-100 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full transition-all" style="width:<?= $barPct ?>%"></div>
                                </div>
                                <span class="text-[10px] text-gray-400 w-8 text-right"><?= $barPct ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 md:p-6">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-4">Token Usage — By AI Model</h3>
            <?php if (empty($modelTokens)): ?>
            <p class="text-gray-400 text-sm">No token activity per model yet.</p>
            <?php else: ?>
            <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-3 md:px-4 py-2 font-bold">Model</th>
                    <th class="px-3 md:px-4 py-2 font-bold">Provider</th>
                    <th class="px-3 md:px-4 py-2 font-bold text-right">Input</th>
                    <th class="px-3 md:px-4 py-2 font-bold text-right">Output</th>
                    <th class="px-3 md:px-4 py-2 font-bold text-right">Total</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($modelTokens as $mt): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-3 md:px-4 py-2 font-semibold text-gray-800 text-xs md:text-sm"><?= htmlspecialchars($mt['model_name']) ?></td>
                        <td class="px-3 md:px-4 py-2 text-gray-500 text-xs md:text-sm"><?= htmlspecialchars($mt['provider_name']) ?></td>
                        <td class="px-3 md:px-4 py-2 text-amber-700 text-right text-xs md:text-sm"><?= number_format($mt['prompt_tokens']) ?></td>
                        <td class="px-3 md:px-4 py-2 text-purple-700 text-right text-xs md:text-sm"><?= number_format($mt['completion_tokens']) ?></td>
                        <td class="px-3 md:px-4 py-2 font-bold text-gray-800 text-right text-xs md:text-sm"><?= number_format($mt['prompt_tokens'] + $mt['completion_tokens']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Assigned Models</h3>
                <form method="POST" action="/admin/userDetail/<?= $user['id'] ?>" class="flex items-center space-x-2">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="action_type" value="assign_model">
                    <select name="model_id" class="text-xs p-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-blue-500">
                        <option value="">+ Assign model</option>
                        <?php foreach ($allModels as $m): if (in_array($m['id'], $assignedModelIds)) continue; ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?> (<?= htmlspecialchars($m['provider_name']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="bg-blue-600 text-white text-xs px-3 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">Add</button>
                </form>
            </div>
            <?php if (empty($assignedModels)): ?>
            <p class="text-gray-400 text-sm">No models assigned. Assign models to control what this user can use.</p>
            <?php else: ?>
            <div class="space-y-2">
            <?php foreach ($assignedModels as $m): ?>
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-100">
                    <div>
                        <p class="font-semibold text-gray-800 text-sm"><?= htmlspecialchars($m['name']) ?></p>
                        <p class="text-xs text-gray-500"><?= htmlspecialchars($m['provider_name']) ?> &middot; ID: <?= htmlspecialchars($m['model_id']) ?></p>
                    </div>
                    <form method="POST" action="/admin/userDetail/<?= $user['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="action_type" value="unassign_model">
                        <input type="hidden" name="model_id" value="<?= $m['id'] ?>">
                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold">Remove</button>
                    </form>
                </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Assigned Personas</h3>
                <form method="POST" action="/admin/userDetail/<?= $user['id'] ?>" class="flex items-center space-x-2">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="action_type" value="assign_persona">
                    <select name="persona_id" class="text-xs p-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-purple-500">
                        <option value="">+ Assign persona</option>
                        <?php foreach ($allPersonas as $p): if (in_array($p['id'], $assignedPersonaIds)) continue; ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="bg-purple-600 text-white text-xs px-3 py-2 rounded-lg font-semibold hover:bg-purple-700 transition">Add</button>
                </form>
            </div>
            <?php $hasPersonas = false; ?>
            <div class="space-y-2">
            <?php foreach ($allPersonas as $p): if (!in_array($p['id'], $assignedPersonaIds)) continue; $hasPersonas = true; ?>
                <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-100">
                    <div>
                        <p class="font-semibold text-gray-800 text-sm"><?= htmlspecialchars($p['name']) ?></p>
                        <p class="text-xs text-gray-500"><?= htmlspecialchars($p['model_name'] ?? '') ?></p>
                    </div>
                    <form method="POST" action="/admin/userDetail/<?= $user['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="action_type" value="unassign_persona">
                        <input type="hidden" name="persona_id" value="<?= $p['id'] ?>">
                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold">Remove</button>
                    </form>
                </div>
            <?php endforeach; ?>
            </div>
            <?php if (!$hasPersonas): ?>
            <p class="text-gray-400 text-sm">No personas assigned. Personas give users pre-configured AI behavior.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php renderAdminFooter(); ?>