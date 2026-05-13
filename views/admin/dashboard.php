<?php
require_once __DIR__ . '/layout.php';
renderAdminHeader('Dashboard');
?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 border border-gray-100 flex items-center transition hover:-translate-y-1 hover:shadow-lg">
        <div class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center mr-4 md:mr-5 shrink-0">
            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </div>
        <div><h3 class="text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1">Total Users</h3><p class="text-2xl md:text-3xl font-extrabold text-gray-800"><?= number_format($totalUsers) ?></p></div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 border border-gray-100 flex items-center transition hover:-translate-y-1 hover:shadow-lg">
        <div class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-green-50 text-green-500 flex items-center justify-center mr-4 md:mr-5 shrink-0">
            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        </div>
        <div><h3 class="text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1">Providers</h3><p class="text-2xl md:text-3xl font-extrabold text-gray-800"><?= number_format($totalProviders) ?></p></div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 border border-gray-100 flex items-center transition hover:-translate-y-1 hover:shadow-lg">
        <div class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center mr-4 md:mr-5 shrink-0">
            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        </div>
        <div><h3 class="text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1">Models</h3><p class="text-2xl md:text-3xl font-extrabold text-gray-800"><?= number_format($totalModels) ?></p></div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 border border-gray-100 flex items-center transition hover:-translate-y-1 hover:shadow-lg">
        <div class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center mr-4 md:mr-5 shrink-0">
            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
        </div>
        <div><h3 class="text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1">Total Tokens</h3><p class="text-2xl md:text-3xl font-extrabold text-gray-800"><?= number_format($totalTokens) ?></p></div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6 md:mb-8">
    <div class="p-4 md:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
        <h3 class="text-lg font-bold text-gray-800">Token Usage Over Time</h3>
        <div class="flex items-center space-x-2">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Range</label>
            <select id="chartRangeSelect" class="text-xs md:text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold focus:outline-none cursor-pointer rounded-full px-3 py-1.5 appearance-none transition-colors duration-200" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2212%22 height=%2212%22 viewBox=%2224 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22%3E%3Cpath d=%22M6 9l6 6 6-6%22/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 10px center; padding-right: 28px;">
                <option value="hourly">Hourly</option>
                <option value="daily" selected>Daily</option>
                <option value="weekly">Weekly</option>
                <option value="monthly">Monthly</option>
                <option value="yearly">Yearly</option>
            </select>
        </div>
    </div>
    <div class="p-4 md:p-6">
        <div class="relative w-full" style="height:320px;">
            <canvas id="tokenChart"></canvas>
        </div>
        <div id="chartLoader" class="absolute inset-0 flex items-center justify-center bg-white/70 hidden">
            <div class="w-8 h-8 border-3 border-blue-100 border-t-blue-600 rounded-full animate-spin"></div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="p-4 md:p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-800">User Token Usage</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead><tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                <th class="px-4 md:px-6 py-3 font-bold">User</th>
                <th class="px-4 md:px-6 py-3 font-bold">Role</th>
                <th class="px-4 md:px-6 py-3 font-bold text-right">Tokens Sent</th>
                <th class="px-4 md:px-6 py-3 font-bold text-right">Tokens Received</th>
                <th class="px-4 md:px-6 py-3 font-bold text-right">Total</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($allUsers as $u): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 md:px-6 py-3 font-medium text-gray-800 text-sm"><?= htmlspecialchars($u['name']) ?></td>
                    <td class="px-4 md:px-6 py-3 text-xs"><span class="px-2 py-0.5 rounded-full font-bold <?= $u['role']==='admin'?'bg-purple-100 text-purple-700':'bg-green-100 text-green-700' ?>"><?= htmlspecialchars($u['role']) ?></span></td>
                    <td class="px-4 md:px-6 py-3 text-sm text-gray-600 text-right"><?= number_format($u['prompt_tokens_used']??0) ?></td>
                    <td class="px-4 md:px-6 py-3 text-sm text-gray-600 text-right"><?= number_format($u['completion_tokens_used']??0) ?></td>
                    <td class="px-4 md:px-6 py-3 text-sm font-bold text-gray-800 text-right"><?= number_format(($u['prompt_tokens_used']??0)+($u['completion_tokens_used']??0)) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php renderAdminFooter(); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
(function() {
    var chart = null;

    function loadChart(range) {
        var canvas = document.getElementById('tokenChart');
        if (!canvas) return;

        fetch('/admin/tokenUsage?range=' + range)
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (!res.success || !res.data.length) return;

                var labels = res.data.map(function(d) { return d.period; });
                var promptData = res.data.map(function(d) { return parseInt(d.prompt) || 0; });
                var completionData = res.data.map(function(d) { return parseInt(d.completion) || 0; });

                if (chart) chart.destroy();

                var ctx = canvas.getContext('2d');
                chart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Prompt Tokens (Sent)',
                                data: promptData,
                                backgroundColor: 'rgba(59, 130, 246, 0.7)',
                                borderColor: 'rgba(59, 130, 246, 1)',
                                borderWidth: 1,
                                borderRadius: 6,
                                borderSkipped: false
                            },
                            {
                                label: 'Completion Tokens (Received)',
                                data: completionData,
                                backgroundColor: 'rgba(16, 185, 129, 0.7)',
                                borderColor: 'rgba(16, 185, 129, 1)',
                                borderWidth: 1,
                                borderRadius: 6,
                                borderSkipped: false
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 20,
                                    font: { size: 12 }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        return ctx.dataset.label + ': ' + ctx.raw.toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: {
                                    maxRotation: 45,
                                    font: { size: 10 }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(0,0,0,0.05)' },
                                ticks: {
                                    font: { size: 11 },
                                    callback: function(v) {
                                        if (v >= 1000000) return (v/1000000).toFixed(1) + 'M';
                                        if (v >= 1000) return (v/1000).toFixed(1) + 'K';
                                        return v;
                                    }
                                }
                            }
                        }
                    }
                });
            })
            .catch(function() {});
    }

    var rangeSelect = document.getElementById('chartRangeSelect');
    if (rangeSelect) {
        rangeSelect.addEventListener('change', function() {
            loadChart(this.value);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() { loadChart('daily'); });
    } else {
        loadChart('daily');
    }
})();
</script>