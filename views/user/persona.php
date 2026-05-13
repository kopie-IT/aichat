<?php
require_once __DIR__ . '/layout.php';
renderUserHeader('Personas');
?>
<div class="p-8 max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Personas</h1>
            <p class="text-gray-500 mt-1">Available AI personas with custom system prompts and behaviors.</p>
        </div>
    </div>

    <?php if (empty($personas)): ?>
    <div class="text-center py-16 bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-blue-500/20">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
        </div>
        <h2 class="text-xl font-bold text-gray-700 mb-2">No personas available</h2>
        <p class="text-gray-400 max-w-md mx-auto">Contact your administrator to create and assign personas for this account.</p>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($personas as $p): ?>
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-400 to-blue-500 flex items-center justify-center text-white font-bold text-xl mb-4 shadow-sm">
                <?= strtoupper(substr($p['name'], 0, 1)) ?>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1"><?= htmlspecialchars($p['name']) ?></h3>
            <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-3 bg-blue-50 inline-block px-2 py-0.5 rounded-full"><?= htmlspecialchars($p['model_name']) ?></p>
            <p class="text-gray-500 text-sm line-clamp-4 mt-2"><?= htmlspecialchars($p['system_prompt']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php renderUserFooter(); ?>
