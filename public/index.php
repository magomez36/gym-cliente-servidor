<?php

use App\AccessController;
use App\AuthController;
use App\ClassController;
use App\DashboardController;
use App\DietController;
use App\HomeController;
use App\InstructorController;
use App\LockerController;
use App\MemberController;
use App\PaymentController;
use App\ProductController;
use App\RoutineController;
use App\ServiceController;

require dirname(__DIR__) . '/vendor/autoload.php';

ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
session_start([
    'use_strict_mode' => 1,
    'use_only_cookies' => 1,
    'cookie_httponly' => true,
    'cookie_secure' => getenv('APP_SECURE_COOKIE') !== '0',
    'cookie_samesite' => 'Lax',
]);

if (!empty($_SESSION['staff']) && time() - (int) ($_SESSION['last_seen'] ?? 0) > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
}

$controllers = [
    'home' => [HomeController::class, ['index']],
    'dashboard' => [DashboardController::class, ['index']],
    'member' => [MemberController::class, ['index', 'create', 'store', 'edit', 'update', 'delete']],
    'class' => [ClassController::class, ['index', 'create', 'store', 'edit', 'update', 'delete']],
    'instructor' => [InstructorController::class, ['index', 'create', 'store', 'edit', 'update', 'delete']],
    'payment' => [PaymentController::class, ['index', 'create', 'store']],
    'service' => [ServiceController::class, ['index', 'show', 'create', 'store', 'edit', 'update', 'toggle']],
    'locker' => [LockerController::class, ['index', 'show', 'store', 'assign', 'release', 'maintenance']],
    'routine' => [RoutineController::class, [
        'index', 'show', 'assigned', 'store', 'update', 'saveExercise', 'saveItem', 'deleteItem', 'assignRoutine',
    ]],
    'diet' => [DietController::class, [
        'index', 'show', 'assigned', 'store', 'update', 'saveDietItem', 'deleteDietItem', 'assignDiet',
    ]],
    'access' => [AccessController::class, ['index', 'checkIn', 'checkOut']],
    'product' => [ProductController::class, ['index', 'show', 'store', 'update', 'moveStock']],
    'auth' => [AuthController::class, ['login', 'authenticate', 'logout']],
];
// Rutas accesibles sin sesión: la presentación pública y el formulario de acceso.
$publicRoutes = ['home' => ['index'], 'auth' => ['login', 'authenticate']];
// La raíz muestra la presentación a visitantes y el tablero al personal autenticado.
$module = $_GET['controller'] ?? (empty($_SESSION['staff']) ? 'home' : 'dashboard');
$action = $_GET['action'] ?? 'index';
if (!is_string($module) || !isset($controllers[$module]) || !in_array($action, $controllers[$module][1], true)) {
    abortRequest(404, 'Página no encontrada.');
}
$writes = [
    'store', 'update', 'delete', 'toggle', 'assign', 'release', 'maintenance', 'authenticate', 'logout',
    'saveExercise', 'saveItem', 'deleteItem', 'assignRoutine',
    'saveDietItem', 'deleteDietItem', 'assignDiet',
    'checkIn', 'checkOut',
    'moveStock',
];
$method = in_array($action, $writes, true) ? 'POST' : 'GET';
if ($_SERVER['REQUEST_METHOD'] !== $method) {
    header('Allow: ' . $method);
    abortRequest(405, 'Método no permitido.');
}

if (empty($_SESSION['staff']) && !in_array($action, $publicRoutes[$module] ?? [], true)) {
    redirectTo('controller=auth&action=login');
}
if (!empty($_SESSION['staff'])) {
    $_SESSION['last_seen'] = time();
}
if ($method === 'POST') {
    if (!validCsrf($_POST['_csrf'] ?? null)) {
        abortRequest(403, 'El formulario expiró. Vuelve a cargar la página.');
    }
    foreach ($_POST as $value) {
        if (!is_string($value)) {
            abortRequest(422, 'El formulario contiene un valor inválido.');
        }
    }
}
$requiresId = [
    'show', 'edit', 'update', 'delete', 'toggle', 'assign', 'release', 'maintenance',
    'saveItem', 'deleteItem', 'assignRoutine',
    'saveDietItem', 'deleteDietItem', 'assignDiet',
    'moveStock',
];
if (in_array($action, $requiresId, true)) {
    $id = $method === 'GET' ? ($_GET['id'] ?? null) : ($_POST['id'] ?? null);
    if (!validId($id)) {
        abortRequest(404, 'Registro no encontrado.');
    }
}

try {
    $controller = new $controllers[$module][0]();
    $controller->$action();
} catch (PDOException $error) {
    if (in_array($error->getCode(), ['23505', '23503'], true)) {
        abortRequest(409, 'El registro está duplicado o tiene datos relacionados.');
    }
    error_log('Fallo de PostgreSQL (' . $error->getCode() . ').');
    abortRequest(500, 'No se pudo completar la solicitud.');
} catch (Throwable $error) {
    error_log((string) $error);
    abortRequest(500, 'No se pudo completar la solicitud.');
}
