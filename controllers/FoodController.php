<?php
require_once 'models/Food.php';
require_once 'models/Category.php';
require_once 'helpers/hauth.php';

class FoodController {
    private $mysqli;
    public function __construct(){ global $mysqli; $this->mysqli=$mysqli; }

    public function menu(){
        $foodModel=new Food($this->mysqli);
        $categoryModel=new Category($this->mysqli);

        $foods=$foodModel->getAll();
        $categories=$categoryModel->getAll();
        require 'views/customer/menu.php';
    }

    public function addToCart(){
        requireLogin();
        // if(!isset($_SESSION['user_id'])) redirect('index.php?page=login');
        $user_id=$_SESSION['user_id'];
        $food_id=clean($_POST['food_id']);
        $quantity=clean($_POST['quantity']);
        global $mysqli;
        $stmt=$mysqli->prepare("INSERT INTO carts (user_id,food_id,quantity) VALUES (?,?,?) ON DUPLICATE KEY UPDATE quantity=quantity+?");
        $stmt->bind_param("iiii",$user_id,$food_id,$quantity,$quantity);
        $stmt->execute();
        redirect('index.php?page=menu');
    }

    public function cart(){
        requireLogin();
        // if(!isset($_SESSION['user_id'])) redirect('index.php?page=login');
        global $mysqli;
        $user_id=$_SESSION['user_id'];
        $result=$mysqli->query("SELECT c.*,f.name,f.price,f.image FROM carts c JOIN foods f ON c.food_id=f.id WHERE c.user_id=$user_id");
        $cart=$result->fetch_all(MYSQLI_ASSOC);
        require 'views/customer/cart.php';
    }

    public function getAllWithCategory()
    {
        $sql = "
            SELECT f.*, c.name AS category_name
            FROM foods f
            LEFT JOIN categories c ON f.category_id = c.id
            ORDER BY c.name, f.name
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

}
