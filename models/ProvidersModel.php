<?php
require_once __DIR__ . '/../utils/Database.php';

class ProvidersModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM providers ORDER BY is_builtin DESC, created_at DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM providers WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function add($name, $baseUrl, $apiKey) {
        $stmt = $this->db->prepare("INSERT INTO providers (name, base_url, api_key, status, is_builtin) VALUES (:name, :base_url, :api_key, 'active', FALSE)");
        $stmt->execute([
            'name' => $name,
            'base_url' => $baseUrl,
            'api_key' => $apiKey,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function delete($id) {
        $provider = $this->getById($id);
        if (!$provider) return false;
        $stmt = $this->db->prepare("DELETE FROM providers WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function activate($id, $apiKey) {
        $stmt = $this->db->prepare("UPDATE providers SET api_key = :api_key, status = 'active' WHERE id = :id");
        return $stmt->execute(['id' => $id, 'api_key' => $apiKey]);
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM providers")->fetchColumn();
    }

    public function getActive() {
        $stmt = $this->db->query("SELECT * FROM providers WHERE status = 'active' ORDER BY name");
        return $stmt->fetchAll();
    }
}