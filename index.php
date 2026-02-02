<?php
// echo "PAGE = " . (isset($_GET['page']) ?$_GET['page']: 'login');
// die;

ob_start(); // start output buffering
// var_dump(file_exists(__DIR__ . '/config/config.php'));
// die;
/**
 * AUTOLOAD CONTROLLERS & MODELS
 */
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . "/controllers/$class.php",
        __DIR__ . "/models/$class.php",
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/OrderController.php';

$orderController = new OrderController($mysqli); // <-- create object

// (new DashboardController($mysqli))->index();

//  $cart = new CartController();

$page = isset($_GET['page']) ? $_GET['page'] : 'menu';
// // if ($page == 'cart') $cart->index();
// if ($page == 'cart_update') $cart->update();
// if ($page == 'cart_remove') $cart->remove();
// if ($page == 'cart_clear') $cart->clear();

$menu = new MenuController($mysqli);
if ($page == 'menu') $menu->index();
if ($page == 'add_to_cart') $menu->addToCart();

switch($page){
    case 'register':  (new AuthController())->register(); break;
    case 'login':  (new AuthController())->login(); break;
    case 'verify_email':  (new AuthController())->verify_email(); break;
    case 'verify_otp':  (new AuthController())->verify_otp(); break;
    case 'logout':  (new AuthController())->logout(); break;
  
  case 'dashboard':
   
    (new DashboardController($mysqli))->index();
    break;

    case 'menu':(new FoodController())->menu(); break;
    case 'add_to_cart':(new FoodController())->addToCart(); break;
    
    
    case 'cart':  (new CartController())->index(); break;
    case 'cart_update':  (new CartController())->update(); break;
    case 'cart_remove':  (new CartController())->remove(); break;
    case 'cart_clear':  (new CartController())->clear(); break;
    
    case 'remove_from_cart':
      (new CartController())->removeFromCart();
    break;

    case 'checkout': $orderController->checkout(); break;
    case 'orders': $orderController->orders(); break;
    case 'admin_dashboard': require 'controllers/AdminController.php'; (new AdminController())->dashboard(); break;
    case 'admin_foods': require 'controllers/AdminController.php'; (new AdminController())->foods(); break;
    case 'admin_categories': require 'controllers/AdminController.php'; (new AdminController())->categories(); break;
    case 'admin_orders': require 'controllers/AdminController.php'; (new AdminController())->orders(); break;
    case 'admin_users': require 'controllers/AdminController.php'; (new AdminController())->users(); break;
    case 'staff_orders': require 'controllers/StaffController.php'; (new StaffController())->orders(); break;
    case 'staff_update_status': require 'controllers/StaffController.php'; (new StaffController())->updateStatus(); break;
    
    case 'pay': (new OrderController())->pay(); break;
    case 'verify_payment': (new OrderController())->verify(); break;
    case 'paystack_callback': (new OrderController($mysqli))->paystack_callback(); break;
    
    case 'admin_delete_category':
    require 'controllers/AdminController.php';
    (new AdminController())->delete(isset($_GET['id']) ?$_GET['id']: null);
    break;
    case 'add_category':  require 'controllers/AdminController.php';(new AdminController($mysqli))->addCategory(); break;
    case 'edit_category':  require 'controllers/AdminController.php';(new AdminController($mysqli))->editCategory(); break;
    case 'delete_category':  require 'controllers/AdminController.php';(new AdminController($mysqli))->deleteCategory(); break;
    
    case 'edit_food':  require 'controllers/AdminController.php';(new AdminController($mysqli))->editFood(); break;
    case 'delete_food':  require 'controllers/AdminController.php';(new AdminController($mysqli))->deleteFood(); break;

    case 'add_user':  require 'controllers/AdminController.php';(new AdminController($mysqli))->addUser(); break;
    case 'edit_user':  require 'controllers/AdminController.php';(new AdminController($mysqli))->editUser(); break;
    case 'delete_user':  require 'controllers/AdminController.php';(new AdminController($mysqli))->deleteUser(); break;
    case 'admin_orders': $admin->orders(); break;
     case 'view_order':
            $id = isset($_GET['id']) ?$_GET['id']: 0;
            $orderController->viewOrder($id);
            break;
    // case 'view_order':
    // (new OrderController())->viewOrder();
    // break;

        case 'pay_order':
            $orderController->payOrder();
            break;
    case 'update_order': $admin->updateOrder(); break;
    
    case 'delete_order': $controller = new OrderController($mysqli); $controller->deleteOrder(); break;
    case 'cart_count':
    (new CartController($mysqli))->count();
    break;
    case 'checkout_payment':
    $controller = new OrderController($mysqli);
    $controller->checkoutPayment();
    break;
    case 'checkout':
    $controller = new OrderController($mysqli);
    $controller->checkout();   // ✅ exists now
    break;
    
    case 'update_order_status':
    (new OrderController($mysqli))->updateStatus();
    break;

    case 'add_food':  require 'controllers/AdminController.php';(new AdminController($mysqli))->addFood(); break;
    
    case 'update_category':
    $controller = new AdminController();
    $controller->updateCategory();
    break;

    // ... rest of cases
    default: echo "404 Page Not Found"; break;
}
ob_end_flush(); // send buffered output
