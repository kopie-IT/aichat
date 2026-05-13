<?php
require_once __DIR__ . '/layout.php';
renderUserHeader('Dashboard');
?>
<div class="p-4 md:p-8 max-w-5xl mx-auto">
    <div class="mb-6 md:mb-8">
        <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 tracking-tight">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
        <p class="text-gray-500 mt-1 md:mt-2 text-sm md:text-base">Here's an overview of your AI usage.</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-10">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl md:rounded-2xl p-4 md:p-6 border border-blue-200 shadow-sm">
            <h3 class="text-blue-600 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1 md:mb-2">Models</h3>
            <p class="text-2xl md:text-4xl font-extrabold text-blue-900"><?= count($models ?? []) ?></p>
        </div>
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl md:rounded-2xl p-4 md:p-6 border border-green-200 shadow-sm">
            <h3 class="text-green-600 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1 md:mb-2">Personas</h3>
            <p class="text-2xl md:text-4xl font-extrabold text-green-900"><?= count($personas ?? []) ?></p>
        </div>
        <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl md:rounded-2xl p-4 md:p-6 border border-amber-200 shadow-sm">
            <h3 class="text-amber-600 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1 md:mb-2">Tokens Sent</h3>
            <p class="text-2xl md:text-4xl font-extrabold text-amber-900"><?= number_format($userStats['prompt_tokens_used'] ?? 0) ?></p>
        </div>
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl md:rounded-2xl p-4 md:p-6 border border-purple-200 shadow-sm col-span-2 md:col-span-1">
            <h3 class="text-purple-600 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1 md:mb-2">Tokens Received</h3>
            <p class="text-2xl md:text-4xl font-extrabold text-purple-900"><?= number_format($userStats['completion_tokens_used'] ?? 0) ?></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Quick Actions</h3>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="/chat" class="p-4 rounded-xl bg-blue-50 hover:bg-blue-100 transition flex items-center space-x-3">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                <span class="font-semibold text-blue-700">Start New Chat</span>
            </a>
            <a href="/dashboard/persona" class="p-4 rounded-xl bg-purple-50 hover:bg-purple-100 transition flex items-center space-x-3">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span class="font-semibold text-purple-700">Manage Personas</span>
            </a>
        </div>
    </div>
</div>
<?php renderUserFooter(); ?>
