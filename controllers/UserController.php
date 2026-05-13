<?php
class UserController {
    public function dashboard() {
        require_once __DIR__ . '/../models/ProvidersModel.php';
        require_once __DIR__ . '/../models/AIModel.php';
        require_once __DIR__ . '/../models/PersonaModel.php';
        require_once __DIR__ . '/../models/UserModel.php';
        $providerModel = new ProvidersModel();
        $aiModelModel = new AIModel();
        $personaModel = new PersonaModel();
        $userModel = new UserModel();
        $providers = $providerModel->getActive();
        $models = $aiModelModel->getAllWithProvider();
        $personas = $personaModel->getUserPersonas($_SESSION['user_id']);
        $userStats = $userModel->getUserById($_SESSION['user_id']);
        require __DIR__ . '/../views/user/dashboard.php';
    }

    public function chat() {
        require_once __DIR__ . '/../models/ProvidersModel.php';
        require_once __DIR__ . '/../models/AIModel.php';
        require_once __DIR__ . '/../models/PersonaModel.php';
        require_once __DIR__ . '/../models/SettingsModel.php';
        $providerModel = new ProvidersModel();
        $aiModelModel = new AIModel();
        $personaModel = new PersonaModel();
        $settingsModel = new SettingsModel();
        $providers = $providerModel->getActive();
        $models = $aiModelModel->getChatModels();
        $personas = $personaModel->getUserPersonas($_SESSION['user_id']);
        $defaultModel = $settingsModel->getSetting('chat_default_model') ?: '';

        $voiceEnabled = false;
        if (isset($_SESSION['user_id'])) {
            require_once __DIR__ . '/../models/UserModel.php';
            $um = new UserModel();
            $user = $um->getUserById($_SESSION['user_id']);
            $voiceEnabled = !empty($user['voice_enabled']);
        }

        require __DIR__ . '/../views/user/chat.php';
    }

    public function send() {
        require_once __DIR__ . '/../models/AIModel.php';
        require_once __DIR__ . '/../models/PersonaModel.php';
        require_once __DIR__ . '/../services/ChatService.php';

        $modelId = (int)($_POST['model_id'] ?? 0);
        $message = trim($_POST['message'] ?? '');
        $historyJson = $_POST['history'] ?? '[]';
        $history = json_decode($historyJson, true) ?: [];
        $personaId = !empty($_POST['persona_id']) ? (int)$_POST['persona_id'] : 0;
        $userId = $_SESSION['user_id'];

        if (!$modelId || !$message) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Model and message are required']);
            exit;
        }

        $aiModelModel = new AIModel();
        $model = $aiModelModel->getById($modelId);

        if (!$model || empty($model['api_key'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid model or provider not configured']);
            exit;
        }

        $systemPrompt = '';
        if ($personaId) {
            $personaModel = new PersonaModel();
            $persona = $personaModel->getById($personaId);
            if ($persona) {
                $userPersonas = $personaModel->getUserPersonas($userId);
                $allowedIds = array_column($userPersonas, 'id');
                if (in_array($personaId, $allowedIds)) {
                    $systemPrompt = $persona['system_prompt'];
                }
            }
        }

        $result = ChatService::send($model['base_url'], $model['api_key'], $model['model_id'], $message, $history, $systemPrompt);

        header('Content-Type: application/json');

        if (isset($result['error'])) {
            echo json_encode(['success' => false, 'message' => $result['error']]);
            exit;
        }

        require_once __DIR__ . '/../models/UserModel.php';
        $userModel = new UserModel();
        $userModel->addTokens($userId, $result['promptTokens'], $result['completionTokens'], $modelId);

        echo json_encode([
            'success' => true,
            'reply' => $result['reply'],
            'images' => $result['images'] ?? [],
            'modelName' => $model['name'],
            'providerName' => $model['provider_name'],
            'promptTokens' => $result['promptTokens'],
            'completionTokens' => $result['completionTokens'],
            'totalTokens' => $result['totalTokens'],
        ]);
        exit;
    }

    public function setup() {
        require __DIR__ . '/../views/user/setup.php';
    }

    public function persona() {
        require_once __DIR__ . '/../models/PersonaModel.php';
        $personaModel = new PersonaModel();
        $personas = $personaModel->getUserPersonas($_SESSION['user_id']);
        require __DIR__ . '/../views/user/persona.php';
    }
}