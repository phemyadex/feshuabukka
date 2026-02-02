<?php

require_once __DIR__ . '/../models/User.php';
require_once 'helpers/hauth.php';

class CartController
{
    public function __construct()
    {
        global $mysqli;
        $this->mysqli = $mysqli;
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }
    }

    /**
     * Display cart page
     */
    
    // Display cart page
    public function index()
        {
            // User must be logged in
           // requireLogin();

            // Load user info
            $userModel = new User($this->mysqli);
           // $currentUser = $userModel->getById($_SESSION['user_id']);

            // Determine role (default to customer)
            $role = isset($currentUser['role']) ? $currentUser['role'] : 'customer';

            // Get cart from session
            $cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

            // Calculate totals (useful for cart list)
            $subtotal = 0;
            foreach ($cartItems as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            // Only customers can view cart
            
            if ($role === 'customer' || $role === 'staff')  {
                include __DIR__ . '/../views/cart/index.php';
                return;
            }

            // Optional: redirect non-customers
            redirect('index.php?page=dashboard');
            exit;
    }


    /**
     * Update cart quantity
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: index.php?page=cart');
            exit;
        }

        foreach ($_POST['quantity'] as $food_id => $qty) {
            $qty = intval($qty);

            if ($qty <= 0) {
                unset($_SESSION['cart'][$food_id]);
            } else {
                $_SESSION['cart'][$food_id]['quantity'] = $qty;
            }
        }

        $_SESSION['success'] = 'Cart updated successfully';
        header('Location: index.php?page=cart');
        exit;
    }

 function removeFromCart()
{
    if (!isset($_SESSION)) {
        session_start();
    }

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id > 0 && isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }

    header('Location: index.php?page=cart');
    exit;
}
    /**
     * Remove item
     */
    public function remove()
    {
        $food_id = intval($_GET['id']);

        if (isset($_SESSION['cart'][$food_id])) {
            unset($_SESSION['cart'][$food_id]);
        }

        header('Location: index.php?page=cart');
        exit;
    }
    

    /**
     * Clear cart
     */
     
     
    public function clear()
    {
        $_SESSION['cart'] = array();
        header('Location: index.php?page=cart');
        exit;
    }

    public function count()
    {
        header('Content-Type: application/json');

        $count = 0;

        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $count += (int) $item['quantity'];
            }
        }

        echo json_encode(['count' => $count]);
        exit;
    }

}
