<?php
class Cart {
    private $mysqli;

    public function __construct($mysqli){
        $this->mysqli = $mysqli;
        if (!isset($_SESSION)) {
            session_start();
        }
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Add item to cart
     */
    public function add($food_id, $name, $price, $quantity = 1){
        if(isset($_SESSION['cart'][$food_id])){
            $_SESSION['cart'][$food_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$food_id] = [
                'id' => $food_id,
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity
            ];
        }
    }

    /**
     * Remove item from cart
     */
    public function remove($food_id){
        if(isset($_SESSION['cart'][$food_id])){
            unset($_SESSION['cart'][$food_id]);
        }
    }

    /**
     * Update quantity of a cart item
     */
    public function update($food_id, $quantity){
        if(isset($_SESSION['cart'][$food_id])){
            $_SESSION['cart'][$food_id]['quantity'] = $quantity;
        }
    }

    /**
     * Clear entire cart
     */
    public function clear(){
        $_SESSION['cart'] = [];
    }

    /**
     * Get all items in the cart
     */
    public function getItems(){
        return $_SESSION['cart'];
    }

    /**
     * Get total price
     */
    public function getTotal(){
        $total = 0;
        foreach($_SESSION['cart'] as $item){
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    /**
     * Count total items
     */
    public function count(){
        $count = 0;
        foreach($_SESSION['cart'] as $item){
            $count += $item['quantity'];
        }
        return $count;
    }
}
