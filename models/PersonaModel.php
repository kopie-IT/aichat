<?php
require_once __DIR__ . '/../utils/Database.php';

class PersonaModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllPersonas() {
        $stmt = $this->db->query("SELECT p.*, m.name AS model_name FROM personas p JOIN models m ON p.base_model_id = m.id ORDER BY p.name");
        return $stmt->fetchAll();
    }

    public function getUserPersonas($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM user_personas WHERE user_id = :uid");
        $stmt->execute(['uid' => $userId]);
        $hasAssignments = (int)$stmt->fetchColumn() > 0;

        if ($hasAssignments) {
            $stmt = $this->db->prepare("
                SELECT p.*, m.name AS model_name 
                FROM personas p 
                JOIN models m ON p.base_model_id = m.id 
                JOIN user_personas up ON p.id = up.persona_id 
                WHERE up.user_id = :uid 
                ORDER BY p.name
            ");
        } else {
            $stmt = $this->db->prepare("
                SELECT p.*, m.name AS model_name 
                FROM personas p 
                JOIN models m ON p.base_model_id = m.id 
                ORDER BY p.name
            ");
        }
        if ($hasAssignments) {
            $stmt->execute(['uid' => $userId]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM personas WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($createdBy, $name, $systemPrompt, $baseModelId) {
        $stmt = $this->db->prepare("INSERT INTO personas (created_by, name, system_prompt, base_model_id) VALUES (:cb, :name, :prompt, :mid)");
        return $stmt->execute(['cb' => $createdBy, 'name' => $name, 'prompt' => $systemPrompt, 'mid' => $baseModelId]);
    }

    public function update($id, $name, $systemPrompt, $baseModelId) {
        $stmt = $this->db->prepare("UPDATE personas SET name = :name, system_prompt = :prompt, base_model_id = :mid WHERE id = :id");
        return $stmt->execute(['name' => $name, 'prompt' => $systemPrompt, 'mid' => $baseModelId, 'id' => $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM personas WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function assignToUser($personaId, $userId) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO user_personas (user_id, persona_id) VALUES (:uid, :pid)");
        return $stmt->execute(['uid' => $userId, 'pid' => $personaId]);
    }

    public function unassignFromUser($personaId, $userId) {
        $stmt = $this->db->prepare("DELETE FROM user_personas WHERE user_id = :uid AND persona_id = :pid");
        return $stmt->execute(['uid' => $userId, 'pid' => $personaId]);
    }

    public function getAssignedUsers($personaId) {
        $stmt = $this->db->prepare("
            SELECT u.id, u.name, u.email 
            FROM users u 
            JOIN user_personas up ON u.id = up.user_id 
            WHERE up.persona_id = :pid 
            ORDER BY u.name
        ");
        $stmt->execute(['pid' => $personaId]);
        return $stmt->fetchAll();
    }

    public function getAssignedPersonaIds($userId) {
        $stmt = $this->db->prepare("SELECT persona_id FROM user_personas WHERE user_id = :uid");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }
}