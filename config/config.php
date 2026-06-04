<?php
// Configuración general de la aplicación
define('APP_NAME', 'PetitBites');
define('APP_URL', 'http://localhost:8000');
define('APP_PATH', dirname(dirname(__FILE__)));
define('APP_PUBLIC', APP_PATH . '/public');

// Configuración de Base de Datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bocaditos_db');
define('DB_PORT', 3306);

// Configuración de sesión
define('SESSION_NAME', 'petitbites_session');
define('SESSION_LIFETIME', 86400); // 24 horas
define('SESSION_SECURE', false); // true en producción con HTTPS
define('SESSION_HTTPONLY', true);

// Roles disponibles
define('ROLES', [
    'cliente' => 'Cliente',
    'vendedor' => 'Vendedor',
    'admin' => 'Administrador'
]);

// Tipos de productos
define('PRODUCT_TYPES', [
    'dulce' => 'Dulce',
    'salado' => 'Salado'
]);

// Estados de órdenes
define('ORDER_STATUS', [
    'pendiente' => 'Pendiente',
    'confirmada' => 'Confirmada',
    'enviada' => 'Enviada',
    'completada' => 'Completada',
    'cancelada' => 'Cancelada'
]);

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'secure' => SESSION_SECURE,
        'httponly' => SESSION_HTTPONLY,
        'samesite' => 'Strict'
    ]);
    session_start();
}

// Autoloader PSR-4
spl_autoload_register(function ($class) {
    $file = APP_PATH . '/app/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Funciones Helper
function isLoggedIn() {
    return isset($_SESSION['user']);
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

function getUserRole() {
    return $_SESSION['user']['role'] ?? null;
}

function hasRole($role) {
    $userRole = getUserRole();
    if (is_array($role)) {
        return in_array($userRole, $role);
    }
    return $userRole === $role;
}

function redirect($url) {
    header('Location: ' . $url);
    exit();
}

function isAdmin() {
    return hasRole('admin');
}

function isVendor() {
    return hasRole('vendedor');
}

function isClient() {
    return hasRole('cliente');
}

function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function setAlert($type, $message) {
    $_SESSION['alert'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/login');
    }
}

function requireRole($roles) {
    if (!isLoggedIn()) {
        redirect('/login');
    }
    if (!hasRole($roles)) {
        redirect('/');
    }
}
?>