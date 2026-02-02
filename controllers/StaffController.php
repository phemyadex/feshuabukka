<?php
require_once __DIR__ . '/../config/config.php';
require_once BASE_PATH . '/models/Order.php';

class StaffController {
    private $mysqli;
    public function __construct(){ global $mysqli; $this->mysqli=$mysqli; }

    public function orders(){
        $orderModel=new Order($this->mysqli);
        $orders=$orderModel->getAll();
        require 'views/staff/orders.php';
    }

    public function updateStatus(){
        $order_id=clean($_POST['order_id']);
        $status=clean($_POST['status']);
        $orderModel=new Order($this->mysqli);
        $orderModel->updateStatus($order_id,$status);
        $_SESSION['success']="Order updated!";
        redirect('index.php?page=staff_orders');
    }
}
