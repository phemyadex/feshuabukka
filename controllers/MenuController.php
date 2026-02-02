<?php
// var_dump(file_exists(__DIR__ .'/views/menu/index.php'));
// die;
class MenuController
{
    private $foodModel;
    private $categoryModel;

    public function __construct($db)
    {
        // Load models
        require_once 'models/Food.php';
        require_once 'models/Category.php';

        $this->foodModel     = new Food($db);
        $this->categoryModel = new Category($db);

    //     // Start session for cart
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Display menu page
     */
    public function index()
    {
        // Get all foods with category names
        $foods = $this->foodModel->getAllWithCategory();

        // Load menu view
        require __DIR__ .'/../views/menu/index.php';
    }

    /**
     * Add item to cart
     */
    public function addToCart()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: index.php?page=menu');
            exit;
        }

        $food_id  = intval($_POST['food_id']);
        $quantity = intval($_POST['quantity']);

        if ($food_id <= 0 || $quantity <= 0) {
            $_SESSION['error'] = 'Invalid food selection';
            header('Location: index.php?page=menu');
            exit;
        }

        // Initialize cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        // Add or update cart item
        if (isset($_SESSION['cart'][$food_id])) {
            $_SESSION['cart'][$food_id]['quantity'] += $quantity;
        } else {
            $food = $this->foodModel->getById($food_id);

            if (!$food) {
                $_SESSION['error'] = 'Food not found';
                header('Location: index.php?page=menu');
                exit;
            }

            $_SESSION['cart'][$food_id] = array(
                'id'       => $food['id'],
                'name'     => $food['name'],
                'price'    => $food['price'],
                'image'    => $food['image'],
                'quantity' => $quantity
            );
        }

        $_SESSION['success'] = 'Item added to cart';
        header('Location: index.php?page=menu');
        exit;
    }
}
