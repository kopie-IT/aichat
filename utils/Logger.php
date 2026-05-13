<?php
class Logger {
    public static function error($message, $isAdmin = false) {
        $date = date('Y-m-d H:i:s');
        $logFile = $isAdmin ? __DIR__ . '/../logs/admin/error.log' : __DIR__ . '/../logs/error.log';
        if (!file_exists(dirname($logFile))) {
            mkdir(dirname($logFile), 0777, true);
        }
        error_log("[$date] ERROR: $message\n", 3, $logFile);
    }
    
    public static function adminActivity($action, $userId, $details = '') {
        $date = date('Y-m-d H:i:s');
        $logFile = __DIR__ . '/../admin/includes/activity_log.php';
        if (!file_exists(dirname($logFile))) {
            mkdir(dirname($logFile), 0777, true);
        }
        if (!file_exists($logFile)) {
            file_put_contents($logFile, "<?php\n// Admin Activity Log\n");
        }
        $logEntry = "/* [$date] User: $userId | Action: $action | Details: $details */\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
}
