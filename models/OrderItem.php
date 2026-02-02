
<?php
class OrderItem {
    private $mysqli;

    public function __construct($mysqli){
        $this->mysqli = $mysqli;
    }

    // Add item to order
    public function add($order_id, $food_id, $quantity, $price){
        $stmt = $this->mysqli->prepare("INSERT INTO order_items (order_id,food_id,quantity,price) VALUES (?,?,?,?)");
        $stmt->bind_param("iiid",$order_id,$food_id,$quantity,$price);
        return $stmt->execute();
    }

 


    // Delete items by order
    public function deleteByOrder($order_id){
        $stmt = $this->mysqli->prepare("DELETE FROM order_items WHERE order_id=?");
        $stmt->bind_param("i",$order_id);
        return $stmt->execute();
    }

   /**
     * Generate Paystack payment link for an order and redirect user
     *
     * @param int $order_id
     * @param string $email
     */
    public function payNow(int $order_id, string $email)
    {
        $total = $this->getTotalAmount($order_id);
        if ($total <= 0) {
            $_SESSION['error'] = "Order has no items or total is invalid.";
            redirect('index.php?page=dashboard');
            exit;
        }

        $reference = 'FSB_' . time() . rand(1000,9999);
           

        $_SESSION['paystack'] = [
            'order_id' => $order_id,
            'reference' => $reference,
            'amount' => $total * 100
        ];

        $fields = [
            'email' => $email,
            'amount' => $total * 100,
            'reference' => $reference,
            'callback_url' => BASE_URL . '/index.php?page=paystack_callback'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.paystack.co/transaction/initialize");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            $_SESSION['error'] = "Payment initialization failed: $curlError";
            redirect('index.php?page=dashboard');
            exit;
        }

        $res = json_decode($response, true);
        if ($res && isset($res['data']['authorization_url'])) {
            header('Location: ' . $res['data']['authorization_url']);
            exit;
        } else {
            $_SESSION['error'] = "Unable to initialize payment: " . (isset($res['message']) ?$res['message']: 'Unknown error');
            redirect('index.php?page=dashboard');
            exit;
        }
    }

    public function getByOrder($order_id){
        $stmt = $this->mysqli->prepare(
            "SELECT oi.*, f.name, f.image 
             FROM order_items oi 
             JOIN foods f ON oi.food_id = f.id 
             WHERE oi.order_id = ?"
        );
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
     /** ✅ THIS METHOD MUST EXIST */
    // Get total amount for an order
    public function getTotalAmount($order_id){
        $stmt = $this->mysqli->prepare("SELECT SUM(quantity * price) AS total FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return isset($result['total']) ? $result['total']: 0;
    }

public function getItemsSummary(int $orderId): string
{
    $stmt = $this->mysqli->prepare("
        SELECT GROUP_CONCAT(
            CONCAT(f.name, ' × ', oi.quantity)
            SEPARATOR ', '
        ) AS summary
        FROM order_items oi
        JOIN foods f ON oi.food_id = f.id
        WHERE oi.order_id = ?
    ");

    $stmt->bind_param("i", $orderId);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    return (string)($result['summary'] ?? '');
}


}
