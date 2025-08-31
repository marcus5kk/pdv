<?php
// Desabilita erros visíveis para API - configuração robusta
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);
error_reporting(0);

// Buffer de saída para evitar saída de erros
ob_start();

session_start();
require_once '../config/database.php';

// Verificação de sessão para API - retorna JSON em vez de redirect
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Sessão expirada. Faça login novamente.',
        'data' => null
    ]);
    exit;
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

function sendResponse($success, $message, $data = null) {
    // Limpar qualquer saída anterior (erros PHP, etc)
    if (ob_get_level()) {
        ob_clean();
    }
    
    // Garantir header JSON
    header('Content-Type: application/json');
    
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $user_id = $_SESSION['user_id'];
    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? '';
    
    switch ($method) {
        case 'GET':
            // Get user profile data
            try {
                $stmt = $db->prepare("
                    SELECT u.id, u.username, u.email, u.full_name, u.role, u.created_at, u.last_login,
                           c.name as company_name
                    FROM users u 
                    LEFT JOIN companies c ON u.company_id = c.id 
                    WHERE u.id = ? AND u.active = true
                ");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
                
                if ($user) {
                    // Remove sensitive data
                    unset($user['password']);
                    sendResponse(true, 'Perfil encontrado', $user);
                } else {
                    sendResponse(false, 'Usuário não encontrado');
                }
            } catch (Exception $e) {
                sendResponse(false, 'Erro ao carregar perfil: ' . $e->getMessage());
            }
            break;
            
        case 'PUT':
            if ($action === 'change_password') {
                // Change password
                try {
                    $input = json_decode(file_get_contents('php://input'), true);
                    $current_password = $input['current_password'] ?? '';
                    $new_password = $input['new_password'] ?? '';
                    
                    if (empty($current_password) || empty($new_password)) {
                        sendResponse(false, 'Senha atual e nova senha são obrigatórias');
                    }
                    
                    if (strlen($new_password) < 6) {
                        sendResponse(false, 'Nova senha deve ter pelo menos 6 caracteres');
                    }
                    
                    // Verify current password
                    $stmt = $db->prepare("SELECT password FROM users WHERE id = ? AND active = true");
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch();
                    
                    if (!$user || !password_verify($current_password, $user['password'])) {
                        sendResponse(false, 'Senha atual incorreta');
                    }
                    
                    // Update password
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                    $stmt->execute([$hashed_password, $user_id]);
                    
                    sendResponse(true, 'Senha alterada com sucesso');
                    
                } catch (Exception $e) {
                    sendResponse(false, 'Erro ao alterar senha: ' . $e->getMessage());
                }
            } else {
                // Update profile data
                try {
                    $input = json_decode(file_get_contents('php://input'), true);
                    $full_name = trim($input['full_name'] ?? '');
                    $username = trim($input['username'] ?? '');
                    $email = trim($input['email'] ?? '');
                    
                    if (empty($full_name) || empty($username) || empty($email)) {
                        sendResponse(false, 'Nome completo, nome de usuário e email são obrigatórios');
                    }
                    
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        sendResponse(false, 'Email inválido');
                    }
                    
                    // Check if username already exists for other users
                    $stmt = $db->prepare("SELECT id FROM users WHERE username = ? AND id != ? AND active = true");
                    $stmt->execute([$username, $user_id]);
                    if ($stmt->fetch()) {
                        sendResponse(false, 'Nome de usuário já existe');
                    }
                    
                    // Check if email already exists for other users
                    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ? AND active = true");
                    $stmt->execute([$email, $user_id]);
                    if ($stmt->fetch()) {
                        sendResponse(false, 'Email já está em uso');
                    }
                    
                    // Update user data
                    $stmt = $db->prepare("UPDATE users SET full_name = ?, username = ?, email = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                    $stmt->execute([$full_name, $username, $email, $user_id]);
                    
                    // Update session data
                    $_SESSION['user_name'] = $full_name;
                    $_SESSION['username'] = $username;
                    $_SESSION['email'] = $email;
                    
                    sendResponse(true, 'Perfil atualizado com sucesso');
                    
                } catch (Exception $e) {
                    sendResponse(false, 'Erro ao atualizar perfil: ' . $e->getMessage());
                }
            }
            break;
            
        default:
            sendResponse(false, 'Método não permitido');
    }
    
} catch (Exception $e) {
    error_log("Profile API Error: " . $e->getMessage());
    sendResponse(false, 'Erro interno do servidor: ' . $e->getMessage());
}
?>