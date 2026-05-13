<?php
require_once __DIR__ . '/../models/UserModel.php';

class AdminController {
    public function index() {
        require_once __DIR__ . '/../utils/Database.php';
        require_once __DIR__ . '/../models/UserModel.php';
        $db = Database::getInstance()->getConnection();
        $um = new UserModel();
        $totalUsers = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $totalProviders = (int)$db->query("SELECT COUNT(*) FROM providers WHERE status = 'active'")->fetchColumn();
        $totalModels = (int)$db->query("SELECT COUNT(*) FROM models")->fetchColumn();
        $totalTokens = $um->getTotalTokens();
        $allUsers = $um->getAllUsers();
        require __DIR__ . '/../views/admin/dashboard.php';
    }
    
    public function tokenUsage() {
        require_once __DIR__ . '/../utils/Database.php';
        $db = Database::getInstance()->getConnection();
        $range = $_GET['range'] ?? 'daily';

        switch ($range) {
            case 'hourly':
                $interval = 'INTERVAL 24 HOUR';
                $groupBy = "DATE_FORMAT(created_at, '%Y-%m-%d %H:00')";
                break;
            case 'weekly':
                $interval = 'INTERVAL 7 DAY';
                $groupBy = "DATE(created_at)";
                break;
            case 'monthly':
                $interval = 'INTERVAL 30 DAY';
                $groupBy = "DATE(created_at)";
                break;
            case 'yearly':
                $interval = 'INTERVAL 12 MONTH';
                $groupBy = "DATE_FORMAT(created_at, '%Y-%m')";
                break;
            default:
                $interval = 'INTERVAL 7 DAY';
                $groupBy = "DATE(created_at)";
        }

        $sql = "SELECT $groupBy AS period, SUM(prompt_tokens) as prompt, SUM(completion_tokens) as completion, SUM(prompt_tokens + completion_tokens) as total FROM token_usage_log WHERE created_at >= NOW() - $interval GROUP BY period ORDER BY period";
        $rows = $db->query($sql)->fetchAll();

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $rows, 'range' => $range]);
        exit;
    }
    
    public function users() {
        require_once __DIR__ . '/../models/PersonaModel.php';
        $userModel = new UserModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['action_type'] ?? '';
            if ($type === 'toggle_voice') {
                $uid = (int)($_POST['user_id'] ?? 0);
                $enabled = ($_POST['voice_enabled'] ?? '0') === '1';
                $userModel->setVoiceEnabled($uid, $enabled);
                header('Location: /admin/users?msg=voice_toggled');
                exit;
            } elseif ($type === 'add_user') {
                $name = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $role = $_POST['role'] ?? 'user';
                if ($name && $email && $password) {
                    $userModel->createUser($name, $email, $password, $role);
                    header('Location: /admin/users?msg=user_added');
                    exit;
                }
            } elseif ($type === 'delete_user') {
                $uid = (int)($_POST['id'] ?? 0);
                if ($uid && $uid != $_SESSION['user_id']) {
                    $userModel->deleteUser($uid);
                    header('Location: /admin/users?msg=user_deleted');
                    exit;
                }
            }
        }

        $users = $userModel->getAllUsers();
        $personaModel = new PersonaModel();
        $allPersonas = $personaModel->getAllPersonas();
        foreach ($users as &$u) {
            $u['assigned_personas'] = $personaModel->getAssignedPersonaIds($u['id']);
        }
        unset($u);
        require __DIR__ . '/../views/admin/users.php';
    }

    public function userDetail($userId = 0) {
        $userId = (int)$userId;
        if (!$userId) { header('Location: /admin/users'); exit; }

        require_once __DIR__ . '/../models/AIModel.php';
        require_once __DIR__ . '/../models/PersonaModel.php';
        $userModel = new UserModel();
        $aiModelModel = new AIModel();
        $personaModel = new PersonaModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['action_type'] ?? '';
            if ($type === 'assign_model') {
                $modelId = (int)($_POST['model_id'] ?? 0);
                if ($modelId) $userModel->assignModel($userId, $modelId);
            } elseif ($type === 'unassign_model') {
                $modelId = (int)($_POST['model_id'] ?? 0);
                if ($modelId) $userModel->unassignModel($userId, $modelId);
            } elseif ($type === 'assign_persona') {
                $personaId = (int)($_POST['persona_id'] ?? 0);
                if ($personaId) $personaModel->assignToUser($personaId, $userId);
            } elseif ($type === 'unassign_persona') {
                $personaId = (int)($_POST['persona_id'] ?? 0);
                if ($personaId) $personaModel->unassignFromUser($personaId, $userId);
            }
            header('Location: /admin/userDetail/' . $userId);
            exit;
        }

        $user = $userModel->getUserById($userId);
        if (!$user) { header('Location: /admin/users'); exit; }

        $assignedModels = $userModel->getUserModels($userId);
        $hourlyTokens = $userModel->getHourlyTokens($userId);
        $modelTokens = $userModel->getTokensByModel($userId);
        $assignedPersonas = $personaModel->getAllPersonas();
        $assignedPersonaIds = $personaModel->getAssignedPersonaIds($userId);
        $assignedModelIds = $userModel->getAssignedModelIds($userId);
        $allModels = $aiModelModel->getChatModels();
        $allPersonas = $personaModel->getAllPersonas();

        require __DIR__ . '/../views/admin/userDetail.php';
    }

public function providers() {
        require_once __DIR__ . '/../models/ProvidersModel.php';
        require_once __DIR__ . '/../models/AIModel.php';
        require_once __DIR__ . '/../services/ModelFetchService.php';
        $providerModel = new ProvidersModel();
        $aiModelModel = new AIModel();

        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['action_type'] ?? '';
            if ($type === 'add_provider') {
                $name = trim($_POST['name'] ?? '');
                $baseUrl = trim($_POST['base_url'] ?? '');
                $apiKey = trim($_POST['api_key'] ?? '');
                if ($name && $baseUrl && $apiKey) {
                    $providerId = $providerModel->add($name, $baseUrl, $apiKey);
                    $fetched = ModelFetchService::fetchFromProvider($baseUrl, $apiKey);
                    if (!isset($fetched['error']) && !empty($fetched)) {
                        foreach ($fetched as $m) {
                            $aiModelModel->add($providerId, $m['name'], $m['model_id'], false);
                        }
                        $message = 'provider_added_models';
                    } else {
                        $message = 'provider_added_no_models';
                    }
                }
            } elseif ($type === 'delete_provider') {
                $id = (int)($_POST['id'] ?? 0);
                if ($id) {
                    $providerModel->delete($id);
                    $message = 'provider_deleted';
                }
            } elseif ($type === 'add_model') {
                $providerId = (int)($_POST['provider_id'] ?? 0);
                $name = trim($_POST['name'] ?? '');
                $modelId = trim($_POST['model_id'] ?? '');
                $isCustom = isset($_POST['is_custom']);
                if ($providerId && $name && $modelId) {
                    $aiModelModel->add($providerId, $name, $modelId, $isCustom);
                    $message = 'model_added';
                }
            } elseif ($type === 'delete_model') {
                $id = (int)($_POST['id'] ?? 0);
                if ($id) {
                    $aiModelModel->delete($id);
                    $message = 'model_deleted';
                }
            } elseif ($type === 'activate_provider') {
                $id = (int)($_POST['id'] ?? 0);
                $apiKey = trim($_POST['api_key'] ?? '');
                if ($id && $apiKey) {
                    $providerModel->activate($id, $apiKey);
                    $provider = $providerModel->getById($id);
                    $fetched = ModelFetchService::fetchFromProvider($provider['base_url'], $apiKey);
                    if (!isset($fetched['error']) && !empty($fetched)) {
                        foreach ($fetched as $m) {
                            $aiModelModel->add($id, $m['name'], $m['model_id'], false);
                        }
                        $message = 'provider_activated';
                    } else {
                        $message = 'gemini_error:' . urlencode($fetched['error'] ?? 'No models found');
                    }
                }
            } elseif ($type === 'bulk_add_models') {
                $providerId = (int)($_POST['provider_id'] ?? 0);
                $selectedIds = $_POST['model_ids'] ?? [];
                if ($providerId && !empty($selectedIds)) {
                    foreach ($selectedIds as $modelId) {
                        $modelName = $_POST['model_name_' . $modelId] ?? $modelId;
                        $exists = $aiModelModel->getAllWithProvider();
                        $alreadyExists = false;
                        foreach ($exists as $e) {
                            if ($e['provider_id'] == $providerId && $e['model_id'] === $modelId) {
                                $alreadyExists = true;
                                break;
                            }
                        }
                        if (!$alreadyExists) {
                            $aiModelModel->add($providerId, $modelName, $modelId, false);
                        }
                    }
                    $message = 'models_pulled';
                }
            }
            header('Location: /admin/providers' . ($message ? "?msg=$message" : ''));
            exit;
        }

        $providers = $providerModel->getAll();
        $models = $aiModelModel->getAllWithProvider();
        $msg = $_GET['msg'] ?? '';
        require __DIR__ . '/../views/admin/providers.php';
    }

    public function pullProviderModels() {
        require_once __DIR__ . '/../models/ProvidersModel.php';
        require_once __DIR__ . '/../services/ModelFetchService.php';
        $providerId = (int)($_GET['id'] ?? 0);
        $providerModel = new ProvidersModel();
        $provider = $providerModel->getById($providerId);
        header('Content-Type: application/json');
        if (!$provider || empty($provider['api_key'])) {
            echo json_encode(['success' => false, 'message' => 'Provider not found or no API key']);
            exit;
        }
        $models = ModelFetchService::fetchFromProvider($provider['base_url'], $provider['api_key']);
        if (isset($models['error'])) {
            echo json_encode(['success' => false, 'message' => $models['error']]);
            exit;
        }
        echo json_encode(['success' => true, 'data' => $models, 'provider_name' => $provider['name']]);
        exit;
    }

    public function personas() {
        require_once __DIR__ . '/../models/PersonaModel.php';
        require_once __DIR__ . '/../models/AIModel.php';
        require_once __DIR__ . '/../models/UserModel.php';
        $personaModel = new PersonaModel();
        $aiModelModel = new AIModel();
        $userModel = new UserModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['action_type'] ?? '';
            if ($type === 'add_persona') {
                $name = trim($_POST['name'] ?? '');
                $systemPrompt = trim($_POST['system_prompt'] ?? '');
                $baseModelId = (int)($_POST['base_model_id'] ?? 0);
                if ($name && $systemPrompt && $baseModelId) {
                    $personaModel->create($_SESSION['user_id'], $name, $systemPrompt, $baseModelId);
                    header('Location: /admin/personas?msg=persona_added');
                    exit;
                }
            } elseif ($type === 'update_persona') {
                $id = (int)($_POST['id'] ?? 0);
                $name = trim($_POST['name'] ?? '');
                $systemPrompt = trim($_POST['system_prompt'] ?? '');
                $baseModelId = (int)($_POST['base_model_id'] ?? 0);
                if ($id && $name && $systemPrompt && $baseModelId) {
                    $personaModel->update($id, $name, $systemPrompt, $baseModelId);
                    header('Location: /admin/personas?msg=persona_updated');
                    exit;
                }
            } elseif ($type === 'delete_persona') {
                $id = (int)($_POST['id'] ?? 0);
                if ($id) {
                    $personaModel->delete($id);
                    header('Location: /admin/personas?msg=persona_deleted');
                    exit;
                }
            } elseif ($type === 'assign_persona') {
                $personaId = (int)($_POST['persona_id'] ?? 0);
                $userId = (int)($_POST['user_id'] ?? 0);
                if ($personaId && $userId) {
                    $personaModel->assignToUser($personaId, $userId);
                    header('Location: /admin/personas?msg=persona_assigned');
                    exit;
                }
            } elseif ($type === 'unassign_persona') {
                $personaId = (int)($_POST['persona_id'] ?? 0);
                $userId = (int)($_POST['user_id'] ?? 0);
                if ($personaId && $userId) {
                    $personaModel->unassignFromUser($personaId, $userId);
                    header('Location: /admin/personas?msg=persona_unassigned');
                    exit;
                }
            }
        }

        $personas = $personaModel->getAllPersonas();
        $models = $aiModelModel->getAllWithProvider();
        $users = $userModel->getAllUsers();
        $msg = $_GET['msg'] ?? '';

        foreach ($personas as &$p) {
            $p['assigned_users'] = $personaModel->getAssignedUsers($p['id']);
        }
        unset($p);

        require __DIR__ . '/../views/admin/personas.php';
    }

    public function settings() {
        require_once __DIR__ . '/../models/SettingsModel.php';
        require_once __DIR__ . '/../models/AIModel.php';
        $settingsModel = new SettingsModel();
        $aiModelModel = new AIModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'app_title' => $_POST['app_title'] ?? '',
                'chat_default_model' => $_POST['chat_default_model'] ?? '',
                'notify_admin_login' => isset($_POST['notify_admin_login']) ? '1' : '0',
                'notify_user_registration' => isset($_POST['notify_user_registration']) ? '1' : '0',
                'notification_email' => $_POST['notification_email'] ?? '',
            ];

            if (isset($_FILES['app_logo']) && $_FILES['app_logo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../public/assets/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $ext = pathinfo($_FILES['app_logo']['name'], PATHINFO_EXTENSION);
                $filename = 'logo_' . time() . '.' . $ext;
                $dest = $uploadDir . $filename;
                if (move_uploaded_file($_FILES['app_logo']['tmp_name'], $dest)) {
                    $data['app_logo'] = '/assets/uploads/' . $filename;
                }
            }

            $settingsModel->updateSettings($data);
            header('Location: /admin/settings?success=1');
            exit;
        }

        $settings = $settingsModel->getAllSettings();
        $chatModels = $aiModelModel->getChatModels();
        require __DIR__ . '/../views/admin/settings.php';
    }
}