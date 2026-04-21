<?php
class Order {
    private $mysqli;
private $db;

    public function __construct($mysqli){
        $this->mysqli = $mysqli;
        //$this->db = $db; // ✅ DB injected
    }


    /**
     * Create a new order
     */
   
    public function create(array $data)
    {
        $sql = "
            INSERT INTO orders 
            (user_id, total, status, payment_status, payment_ref, ordered_by, delivery_address, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ";

        $stmt = $this->mysqli->prepare($sql);

        // ❌ Prepare failed
        if (!$stmt) {
            echo "Prepare failed: " . $this->mysqli->error;
            die;
        }

        $stmt->bind_param(
            "idsssss",
            $data['user_id'],
            $data['total'],
            $data['status'],
            $data['payment_status'],
            $data['payment_ref'],
            $data['ordered_by'],
            $data['delivery_address']
        );

        // ❌ Execute failed
        if (!$stmt->execute()) {
            echo "Execute failed: " . $stmt->error;
            die;
        }

        // ✅ Success
        return $stmt->insert_id;
    }

    //  public function create(array $data): int|false
    // {
    //     $stmt = $this->mysqli->prepare("
    //         INSERT INTO orders
    //         (user_id, total, status, payment_status, payment_ref,
    //          ordered_by, delivery_address, guest_email, guest_phone)
    //         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    //     ");

    //     $stmt->bind_param(
    //         "idsssssss",
    //         $data['user_id'],
    //         $data['total'],
    //         $data['status'],
    //         $data['payment_status'],
    //         $data['payment_ref'],
    //         $data['ordered_by'],
    //         $data['delivery_address'],
    //         $data['guest_email'],
    //         $data['guest_phone']
    //     );

    //     if (!$stmt->execute()) {
    //         return false;
    //     }

    //     return $stmt->insert_id;
    // }
    
    public function getByUser($user_id) {
        $stmt = $this->mysqli->prepare(
            "SELECT o.id, u.name AS customer_name, o.total, o.status, o.payment_status, o.created_at
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    /**
     * Update payment info
     */
    public function updatePayment($order_id, $payment_status, $payment_ref){
        $stmt = $this->mysqli->prepare("UPDATE orders SET payment_status=?, payment_ref=? WHERE id=?");
        $stmt->bind_param("ssi", $payment_status, $payment_ref, $order_id);
        return $stmt->execute();
    }

    
    /**
     * Get all orders
     */
    public function getAll(){
        $query = "SELECT o.*, u.name as customer_name, u.email
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id=u.id 
                  ORDER BY o.created_at DESC";
        $result = $this->mysqli->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllOrders() {
        $sql = "SELECT * FROM orders";
        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt) return [];
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    /**
     * Get orders by user ID
     */
   

    /**
     * Get single order by ID
     */
    public function getById($order_id){
        $stmt = $this->mysqli->prepare("SELECT * FROM orders WHERE id=?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


    public function delete($id)
    {
        $this->mysqli->query("DELETE FROM order_items WHERE order_id=$id");
        return $this->mysqli->query("DELETE FROM orders WHERE id=$id");
    }

    public function checkoutPayment()
    {
        requireLogin();

        // Ensure Paystack session exists
        if (!isset($_SESSION['paystack'])) {
            $_SESSION['error'] = "Invalid payment session";
            redirect('index.php?page=cart');
            exit;
        }

        $orderId   = $_SESSION['paystack']['order_id'];
        $reference = $_SESSION['paystack']['reference'];
        $amount    = $_SESSION['paystack']['amount'];

        $orderModel = new Order($this->mysqli);
        $order      = $orderModel->getById($orderId);

        if (!$order) {
            $_SESSION['error'] = "Order not found";
            redirect('index.php?page=cart');
            exit;
        }

        // Load checkout payment view
        require_once 'views/checkout/checkout_payment.php';
    }

    public function updatePaymentRef(int $order_id, string $newRef)
    {
        $stmt = $this->mysqli->prepare(
            "UPDATE orders SET payment_ref = ? WHERE id = ?"
        );
        $stmt->bind_param("si", $newRef, $order_id);
        return $stmt->execute();
    }
    
    /**
     * Update order status
     */
    
     public function updateStatus($orderId, $status)
    {
       
        $stmt = $this->mysqli->prepare(
            "UPDATE orders SET status = ? WHERE id = ?"
        );
        $stmt->bind_param("si", $status, $orderId);
        return $stmt->execute();
    }

    public function getItemsSummary(int $orderId): string
    {
        $stmt = $this->mysqli->prepare("
            SELECT GROUP_CONCAT(CONCAT(food_name, ' × ', quantity) SEPARATOR ', ')
            AS summary
            FROM order_items
            WHERE order_id = ?
        ");
        $stmt->execute([$orderId]);
        return (string)($stmt->fetchColumn() ?? '');
    }

    public function getRecentOrders(int $limit = 10): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM orders 
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

     public function getRecentOrdersWithItems(int $userId, int $limit = 10): array
    {
        $sql = "
            SELECT 
                o.*,
                u.name AS customer_name,
                u.email
            FROM orders o
            INNER JOIN users u ON o.user_id = u.id
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC
            LIMIT ?
        ";

        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ii", $userId, $limit);
        $stmt->execute();

        $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        if (empty($orders)) {
            return [];
        }

        $orderItemModel = new OrderItem($this->mysqli);
        $results = [];

        foreach ($orders as $order) {
            $results[] = [
                'order' => $order,
                'items' => $orderItemModel->getByOrder($order['id']),
                'total' => $orderItemModel->getTotalAmount($order['id']),
            ];
        }

        return $results;
    }

public function getRecent(int $limit = 10): array
{
    $sql = "
        SELECT o.*, u.name AS customer_name
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC
        LIMIT ?
    ";

    $stmt = $this->mysqli->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}


}


