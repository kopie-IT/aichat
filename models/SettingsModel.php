<?php
require_once __DIR__ . '/../utils/Database.php';

class SettingsModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllSettings() {
        $stmt = $this->db->query("SELECT setting_key, setting_value FROM settings");
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['setting_key']] = $row['setting_value'];
        }
        return $result;
    }

    public function getSetting($key) {
        $stmt = $this->db->prepare("SELECT setting_value FROM settings WHERE setting_key = :key");
        $stmt->execute(['key' => $key]);
        $row = $stmt->fetch();
        return $row ? $row['setting_value'] : null;
    }

    public function setSetting($key, $value) {
        $stmt = $this->db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value2");
        return $stmt->execute(['key' => $key, 'value' => $value, 'value2' => $value]);
    }

    public function updateSettings($data) {
        foreach ($data as $key => $value) {
            $this->setSetting($key, $value);
        }
        return true;
    }
}