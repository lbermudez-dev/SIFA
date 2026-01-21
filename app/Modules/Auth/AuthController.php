<?php
namespace App\Modules\Auth;

use App\Core\DB;
use App\Core\Session;

class AuthController
{
    public function loginForm(): void
    {
        $title = "Iniciar sesión - " . APP_NAME;
        require BASE_PATH . '/app/Views/auth/login.php';
    }

  
    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            http_response_code(400);
            echo "Usuario y contraseña son requeridos";
            return;
        }

        $pdo = DB::pdo();
        $stmt = $pdo->prepare("SELECT id, role_id, full_name, username, password_hash, is_active
                               FROM users
                               WHERE username = ?
                               LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || (int)$user['is_active'] !== 1) {
            http_response_code(401);
            echo "Credenciales inválidas";
            return;
        }

        if (!password_verify($password, $user['password_hash'])) {
            http_response_code(401);
            echo "Credenciales inválidas";
            return;
        }

        
  // Traer permisos del rol
$permStmt = $pdo->prepare("
    SELECT p.code
    FROM permissions p
    INNER JOIN role_permissions rp ON rp.permission_id = p.id
    WHERE rp.role_id = ?
");
$permStmt->execute([(int)$user['role_id']]);
$perms = array_column($permStmt->fetchAll(), 'code');

Session::set('user', [
    'id' => (int)$user['id'],
    'role_id' => (int)$user['role_id'],
    'full_name' => $user['full_name'],
    'username' => $user['username'],
    'permissions' => $perms,
]);

       
        header("Location: " . BASE_URL . "/dashboard");
        exit;
         
    }
 
 

    public function logout(): void
    {
        Session::destroy();
        header("Location: " . BASE_URL . "/login");
        exit;
    }
}
