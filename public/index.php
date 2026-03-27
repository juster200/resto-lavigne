<?php
// AUTO-COMMENT: Fichier public\index.php - logique PHP / vue.
/**
 * Main front controller.
 */

 // IMPORTANT: demarre la session pour gerer connexion, panier et messages flash.
session_start();

 // IMPORTANT: definit une constante globale utilisee dans toute l application.
define('BASE_PATH', dirname(__DIR__));
 // IMPORTANT: definit une constante globale utilisee dans toute l application.
define('PUBLIC_PATH', BASE_PATH . '/public');

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
 // IMPORTANT: controle une condition critique de validation/securite.
if ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') {
    $scriptDir = '';
}
$appBaseUrl = rtrim((string) preg_replace('#/public$#', '', $scriptDir), '/');
 // IMPORTANT: definit une constante globale utilisee dans toute l application.
define('APP_BASE_URL', $appBaseUrl);

 // IMPORTANT: controle une condition critique de validation/securite.
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

 // IMPORTANT: controle une condition critique de validation/securite.
if (!function_exists('route_url')) {
    function route_url($action = 'index', $params = [])
    {
        $query = http_build_query(array_merge(['action' => $action], $params));
        $base = APP_BASE_URL !== '' ? APP_BASE_URL : '';
        return $base . '/index.php?' . $query;
    }
}

 // IMPORTANT: controle une condition critique de validation/securite.
if (!function_exists('asset_url')) {
    function asset_url($path)
    {
        $base = APP_BASE_URL !== '' ? APP_BASE_URL : '';
        return $base . '/public/' . ltrim((string) $path, '/');
    }
}

 // IMPORTANT: controle une condition critique de validation/securite.
if (!function_exists('available_asset_images')) {
    function available_asset_images()
    {
        static $cache = null;
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($cache !== null) {
            return $cache;
        }

        $cache = [];
        $directories = [
            PUBLIC_PATH . '/assets/image',
            PUBLIC_PATH . '/assets/images',
        ];

        foreach ($directories as $dir) {
 // IMPORTANT: controle une condition critique de validation/securite.
            if (!is_dir($dir)) {
                continue;
            }

            foreach (scandir($dir) as $file) {
 // IMPORTANT: controle une condition critique de validation/securite.
                if ($file === '.' || $file === '..') {
                    continue;
                }

                $absolute = $dir . '/' . $file;
 // IMPORTANT: controle une condition critique de validation/securite.
                if (!is_file($absolute)) {
                    continue;
                }

                $ext = strtolower(pathinfo($absolute, PATHINFO_EXTENSION));
 // IMPORTANT: controle une condition critique de validation/securite.
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
                    continue;
                }

                $relativePublicPath = str_replace('\\', '/', substr($absolute, strlen(PUBLIC_PATH) + 1));
                $cache[] = $relativePublicPath;
            }
        }

        sort($cache);
        return $cache;
    }
}

 // IMPORTANT: controle une condition critique de validation/securite.
if (!function_exists('product_image_url')) {
    function product_image_url($imageName)
    {
        $name = trim((string) $imageName);

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($name === '') {
            return asset_url('assets/image-placeholder.svg');
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if (preg_match('/^https?:\/\//i', $name)) {
            return $name;
        }

        $normalized = ltrim(str_replace('\\', '/', $name), '/');
        $candidates = [];

 // IMPORTANT: controle une condition critique de validation/securite.
        if (strpos($normalized, 'assets/') === 0) {
            $candidates[] = $normalized;
        }

        $candidates[] = 'assets/image/' . $normalized;
        $candidates[] = 'assets/images/' . $normalized;

        foreach ($candidates as $candidate) {
 // IMPORTANT: controle une condition critique de validation/securite.
            if (is_file(PUBLIC_PATH . '/' . $candidate)) {
                return asset_url($candidate);
            }
        }

        return asset_url('assets/image-placeholder.svg');
    }
}

 // IMPORTANT: controle une condition critique de validation/securite.
if (!function_exists('status_label')) {
    function status_label($status)
    {
        $map = [
            'en_attente' => 'En attente',
            'validee' => 'Validee',
            'rejetee' => 'Rejetee',
        ];
        return $map[$status] ?? 'Inconnu';
    }
}

 // IMPORTANT: controle une condition critique de validation/securite.
if (!function_exists('status_class')) {
    function status_class($status)
    {
        $map = [
            'en_attente' => 'status-pending',
            'validee' => 'status-approved',
            'rejetee' => 'status-rejected',
        ];
        return $map[$status] ?? 'status-pending';
    }
}

 // IMPORTANT: active le chargement automatique des classes (controllers/models/config).
spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . '/controllers/',
        BASE_PATH . '/models/',
        BASE_PATH . '/config/',
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
 // IMPORTANT: controle une condition critique de validation/securite.
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

 // IMPORTANT: recupere l action demandee depuis l URL.
$action = $_GET['action'] ?? 'index';
 // IMPORTANT: controle une condition critique de validation/securite.
if ($action === '' || $action === 'public/index.php') {
 // IMPORTANT: recupere l action demandee depuis l URL.
    $action = 'index';
}

 // IMPORTANT: routeur principal qui mappe action -> controleur/methode.
switch ($action) {
 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'index':
        (new HomeController())->index();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'about':
        (new CommentController())->about();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'add_comment':
        (new CommentController())->addComment();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'menu':
        (new ProductController())->menu();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'add_to_cart':
        (new CartController())->add();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'cart':
        (new CartController())->show();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'remove_from_cart':
        (new CartController())->remove();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'update_cart':
        (new CartController())->update();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'clear_cart':
        (new CartController())->clear();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'checkout':
        (new OrderController())->checkoutForm();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'place_order':
        (new OrderController())->checkout();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'my_orders':
        (new OrderController())->myOrders();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'reservation':
        (new ReservationController())->reservationForm();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'create_reservation':
        (new ReservationController())->create();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'my_reservations':
        (new ReservationController())->myReservations();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'register':
        (new AuthController())->registerForm();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'do_register':
        (new AuthController())->register();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'login':
        (new AuthController())->loginForm();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'do_login':
        (new AuthController())->login();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'logout':
        (new AuthController())->logout();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin':
        (new AdminController())->dashboard();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_add_product':
        (new AdminController())->addProductForm();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_do_add_product':
        (new AdminController())->addProduct();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_edit_product':
        (new AdminController())->editProductForm();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_update_product':
        (new AdminController())->updateProduct();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_delete_product':
        (new AdminController())->deleteProduct();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_edit_order':
        (new AdminController())->editOrderForm();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_update_order':
        (new AdminController())->updateOrder();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_set_order_status':
        (new AdminController())->setOrderStatus();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_delete_order':
        (new AdminController())->deleteOrder();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_edit_reservation':
        (new AdminController())->editReservationForm();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_update_reservation':
        (new AdminController())->updateReservation();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_set_reservation_status':
        (new AdminController())->setReservationStatus();
        break;

 // IMPORTANT: route active; execute une fonctionnalite specifique.
    case 'admin_delete_reservation':
        (new AdminController())->deleteReservation();
        break;

 // IMPORTANT: gestion du cas non reconnu (404).
    default:
        http_response_code(404);
        echo 'Page non trouvee.';
        break;
}
