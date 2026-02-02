<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Food.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/OrderItem.php';
require_once 'helpers/hauth.php';

class DashboardController {
    private $mysqli;

    public function __construct($mysqli) {
        $this->mysqli = $mysqli;
    }

    public function index()
    {
        requireLogin();

        // ===== Current user =====
        $userModel  = new User($this->mysqli);
        $currentUser = $userModel->getById($_SESSION['user_id']);

        if (!$currentUser) {
            logoutUser();
        }

        $role = $currentUser['role'] ?? 'customer';

        // ===== Shared models =====
        $categoryModel  = new Category($this->mysqli);
        $orderModel     = new Order($this->mysqli);
        $orderItemModel = new OrderItem($this->mysqli);
        $foodModel      = new Food($this->mysqli);

        $categories = $categoryModel->getAllCategories();

        // ======================================================
        // ADMIN DASHBOARD
        // ======================================================
        if ($role === 'admin') {

            $users  = $userModel->getAllUsers();
            $foods  = $foodModel->getAll();
            $orders = $orderModel->getRecent(); // 🔥 use recent, not all

            $totalOrders    = count($orders);
            $totalCustomers = count($users);
            $totalFoods     = count($foods);
            $totalSales     = 0;

            // Prepare dashboard-safe orders
            foreach ($orders as &$order) {
                $order['total'] = $orderItemModel->getTotalAmount($order['id']);
                $order['items_summary'] = $orderItemModel->getItemsSummary($order['id']);
                $totalSales += $order['total'];
            }

            require BASE_PATH . '/views/admin/dashboard.php';
            return;
        }

        // ======================================================
        // CUSTOMER DASHBOARD
        // ======================================================
        $orders = $orderModel->getByUser($_SESSION['user_id']);

        $totalOrders = count($orders);
        $totalSales  = 0;

        foreach ($orders as &$order) {
            $order['items'] = $orderItemModel->getByOrder($order['id']);
            $order['total'] = $orderItemModel->getTotalAmount($order['id']);
            $totalSales += $order['total'];
        }

        $totalCustomers = 0;
        $totalFoods     = count($foodModel->getAll());
        
            // Recent Orders (🔥 THIS feeds your dashboard table)
            $ordersDetailed = $orderModel->getRecentOrdersWithItems(
                $_SESSION['user_id'],
                10
            );

        //require BASE_PATH . '/views/customer/orders.php';
        require BASE_PATH . '/views/dashboard/index.php';

    }

}
