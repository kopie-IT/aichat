<?php
require_once __DIR__ . '/../models/SettingsModel.php';
$sm = new SettingsModel();
$settings = $sm->getAllSettings();
$appTitle = $settings['app_title'] ?? 'AI Chat';
$logo = $settings['app_logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - <?= htmlspecialchars($appTitle) ?></title>
    <?php if ($logo): ?>
    <link rel="icon" href="<?= htmlspecialchars($logo) ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body class="bg-gray-900 flex items-center justify-center h-screen px-4">
    <div class="bg-gray-800 p-6 md:p-8 rounded-xl shadow-2xl w-full max-w-md">
        <div class="flex flex-col items-center mb-6">
            <?php if ($logo): ?>
            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" class="w-16 h-16 object-contain rounded-xl mb-4">
            <?php endif; ?>
            <h2 class="text-2xl md:text-3xl font-bold text-white"><?= htmlspecialchars(strtoupper($appTitle)) ?><span class="text-blue-500">.</span></h2>
        </div>
        <form id="loginForm">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="mb-4">
                <label class="block text-gray-400 mb-2 text-sm uppercase tracking-wider">Email</label>
                <input type="email" name="email" class="w-full p-3 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-600 transition" required placeholder="admin@admin.com">
            </div>
            <div class="mb-6">
                <label class="block text-gray-400 mb-2 text-sm uppercase tracking-wider">Password</label>
                <input type="password" name="password" class="w-full p-3 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-600 transition" required placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded font-bold hover:bg-blue-700 transition shadow-lg flex justify-center items-center">
                <span id="btnText">Sign In</span>
                <div id="loading" class="hidden ml-2 border-2 border-white border-t-transparent rounded-full w-5 h-5 animate-spin"></div>
            </button>
        </form>
        <div id="loginError" class="text-red-400 mt-4 text-center hidden text-sm"></div>
    </div>
    
    <script>
        $('#loginForm').submit(function(e) {
            e.preventDefault();
            $('#btnText').text('Authenticating...');
            $('#loading').removeClass('hidden');
            $('#loginError').addClass('hidden');
            
            $.ajax({
                url: '/auth/login',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('body').fadeOut(300, function() {
                            window.location.href = response.redirect;
                        });
                    } else {
                        $('#btnText').text('Sign In');
                        $('#loading').addClass('hidden');
                        $('#loginError').text(response.message).removeClass('hidden');
                    }
                },
                error: function() {
                    $('#btnText').text('Sign In');
                    $('#loading').addClass('hidden');
                    $('#loginError').text('An error occurred. Please try again.').removeClass('hidden');
                }
            });
        });
    </script>
</body>
</html>