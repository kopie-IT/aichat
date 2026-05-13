<?php
require_once __DIR__ . '/../utils/Database.php';

class UserModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getUserByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function createUser($name, $email, $password, $role = 'user') {
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)");
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role' => $role
        ]);
    }
    
    public function getAllUsers() {
        $stmt = $this->db->query("SELECT id, name, email, role, voice_enabled, prompt_tokens_used, completion_tokens_used, created_at FROM users");
        return $stmt->fetchAll();
    }

    public function addTokens($userId, $promptTokens, $completionTokens, $modelId = 0) {
        $result = $this->db->prepare("UPDATE users SET prompt_tokens_used = prompt_tokens_used + :pt, completion_tokens_used = completion_tokens_used + :ct WHERE id = :id")
            ->execute(['id' => $userId, 'pt' => $promptTokens, 'ct' => $completionTokens]);
        $hour = date('Y-m-d H:00:00');
        $this->db->prepare("INSERT INTO token_hourly (user_id, hour, prompt_tokens, completion_tokens) VALUES (:uid, :h, :pt, :ct) ON DUPLICATE KEY UPDATE prompt_tokens = prompt_tokens + :pt2, completion_tokens = completion_tokens + :ct2")
            ->execute(['uid' => $userId, 'h' => $hour, 'pt' => $promptTokens, 'ct' => $completionTokens, 'pt2' => $promptTokens, 'ct2' => $completionTokens]);
        if ($modelId > 0) {
            $this->db->prepare("INSERT INTO token_model (user_id, model_id, prompt_tokens, completion_tokens) VALUES (:uid, :mid, :pt, :ct) ON DUPLICATE KEY UPDATE prompt_tokens = prompt_tokens + :pt2, completion_tokens = completion_tokens + :ct2")
                ->execute(['uid' => $userId, 'mid' => $modelId, 'pt' => $promptTokens, 'ct' => $completionTokens, 'pt2' => $promptTokens, 'ct2' => $completionTokens]);
        }
        return $result;
    }

    public function getTokensByModel($userId) {
        $stmt = $this->db->prepare("SELECT tm.*, m.name AS model_name, p.name AS provider_name FROM token_model tm JOIN models m ON tm.model_id = m.id JOIN providers p ON m.provider_id = p.id WHERE tm.user_id = :uid ORDER BY tm.completion_tokens + tm.prompt_tokens DESC");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getHourlyTokens($userId, $hours = 48) {
        $stmt = $this->db->prepare("SELECT hour, prompt_tokens, completion_tokens, (prompt_tokens + completion_tokens) AS total FROM token_hourly WHERE user_id = :uid AND hour >= DATE_SUB(NOW(), INTERVAL :h HOUR) ORDER BY hour ASC");
        $stmt->execute(['uid' => $userId, 'h' => $hours]);
        return $stmt->fetchAll();
    }

    public function getTotalTokens() {
        return (int)$this->db->query("SELECT COALESCE(SUM(prompt_tokens_used + completion_tokens_used), 0) FROM users")->fetchColumn();
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function setVoiceEnabled($id, $enabled) {
        $stmt = $this->db->prepare("UPDATE users SET voice_enabled = :ve WHERE id = :id");
        return $stmt->execute(['id' => $id, 've' => $enabled ? 1 : 0]);
    }

    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getUserModels($userId) {
        $stmt = $this->db->prepare("SELECT m.*, p.name AS provider_name FROM models m JOIN providers p ON m.provider_id = p.id JOIN user_models um ON m.id = um.model_id WHERE um.user_id = :uid ORDER BY m.name");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function assignModel($userId, $modelId) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO user_models (user_id, model_id) VALUES (:uid, :mid)");
        return $stmt->execute(['uid' => $userId, 'mid' => $modelId]);
    }

    public function unassignModel($userId, $modelId) {
        $stmt = $this->db->prepare("DELETE FROM user_models WHERE user_id = :uid AND model_id = :mid");
        return $stmt->execute(['uid' => $userId, 'mid' => $modelId]);
    }

    public function getAssignedModelIds($userId) {
        $stmt = $this->db->prepare("SELECT model_id FROM user_models WHERE user_id = :uid");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }
}
