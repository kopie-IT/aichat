<?php
require_once __DIR__ . '/../utils/Database.php';

class AIModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllWithProvider() {
        $stmt = $this->db->query(
            "SELECT m.*, p.name AS provider_name
             FROM models m
             JOIN providers p ON m.provider_id = p.id
             ORDER BY m.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function getChatModels() {
        $stmt = $this->db->query(
            "SELECT m.*, p.name AS provider_name
             FROM models m
             JOIN providers p ON m.provider_id = p.id
             WHERE LOWER(m.model_id) NOT LIKE '%tts%'
               AND LOWER(m.model_id) NOT LIKE '%clip%'
               AND LOWER(m.model_id) NOT LIKE '%computer%'
               AND LOWER(m.model_id) NOT LIKE '%audio%'
               AND LOWER(m.model_id) NOT LIKE '%speech%'
             ORDER BY m.name"
        );
        return $stmt->fetchAll();
    }

    public function getTtsModels() {
        $stmt = $this->db->query(
            "SELECT m.*, p.name AS provider_name, p.api_key
             FROM models m
             JOIN providers p ON m.provider_id = p.id
             WHERE LOWER(m.model_id) LIKE '%tts%'
                OR LOWER(m.model_id) LIKE '%audio%'
                OR LOWER(m.model_id) LIKE '%speech%'
             ORDER BY m.name"
        );
        return $stmt->fetchAll();
    }

    public function add($providerId, $name, $modelId, $isCustom = false) {
        $stmt = $this->db->prepare(
            "INSERT INTO models (provider_id, name, model_id, is_custom) VALUES (:provider_id, :name, :model_id, :is_custom)"
        );
        return $stmt->execute([
            'provider_id' => $providerId,
            'name' => $name,
            'model_id' => $modelId,
            'is_custom' => $isCustom ? 1 : 0,
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM models WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT m.*, p.name AS provider_name, p.api_key, p.base_url FROM models m JOIN providers p ON m.provider_id = p.id WHERE m.id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM models")->fetchColumn();
    }
}