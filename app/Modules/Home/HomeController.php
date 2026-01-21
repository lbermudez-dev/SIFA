<?php
namespace App\Modules\Home;

use App\Core\Auth;       // 👈 ESTA ES LA CLAVE
use App\Core\Session;

class HomeController
{
    public function index(): void
    {
        $title = APP_NAME;
        require BASE_PATH . '/app/Views/home.php';
    }

    public function dashboard(): void
    {
        if (!Auth::check()) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        if (!Auth::can('dashboard.view')) {
            http_response_code(403);
            echo "403 - No tienes permiso para ver el dashboard";
            return;
        }

        $title = "Dashboard - " . APP_NAME;
        require BASE_PATH . '/app/Views/dashboard.php';
    }
}
