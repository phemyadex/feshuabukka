<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Food.php';
require_once __DIR__ . '/../models/OrderItem.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/User.php';
require_once 'helpers/hauth.php';


class OrderController {
    private $mysqli;
    private $orderModel; 
    public function __construct(){ 
        global $mysqli; $this->mysqli=$mysqli;
        $this->orderModel = new Order($mysqli);
        
    }

    
//    public function checkout()
//     {
//         // Validate cart
//         if (empty($_SESSION['cart'])) {
//             $_SESSION['error'] = "Your cart is empty";
//             redirect('index.php?page=cart');
//             exit;
//         }
    
//         $cartItems = $_SESSION['cart'];
//         $isGuest   = !isset($_SESSION['user_id']);
    
//         $orderModel     = new Order($this->mysqli);
//         $orderItemModel = new OrderItem($this->mysqli);
//         $userModel      = new User($this->mysqli);
    
//         $userId = null;
//         $user   = null;
    
//         /**
//          * ============================
//          * AUTHENTICATED USER
//          * ============================
//          */
//         if (!$isGuest) {
//             $userId = $_SESSION['user_id'];
//             $user   = $userModel->getById($userId);
    
//             if (!$user) {
//                 $_SESSION['error'] = "User not found";
//                 redirect('index.php?page=cart');
//                 exit;
//             }
//         }
    
//         /**
//          * ============================
//          * GUEST USER
//          * ============================
//          */
//         if ($isGuest) {
//             if (empty($_SESSION['guest_checkout'])) {
//                 // Redirect guest to info form
//                 redirect('index.php?page=guest_checkout');
//                 exit;
//             }
    
//             $guest = $_SESSION['guest_checkout'];
    
//             if (empty($guest['name']) || empty($guest['email']) || empty($guest['phone'])) {
//                 $_SESSION['error'] = "Guest details incomplete";
//                 redirect('index.php?page=guest_checkout');
//                 exit;
//             }
//         }
    
//         /**
//          * ============================
//          * CALCULATE TOTAL
//          * ============================
//          */
//         $total = 0;
//         foreach ($cartItems as $item) {
//             $total += $item['price'] * $item['quantity'];
//         }
    
//         // Generate payment reference
//         $paymentRef = 'FSB_' . uniqid();
    
//         /**
//          * ============================
//          * CREATE ORDER
//          * ============================
//          */
//         $orderData = [
//             'user_id'          => $userId, // null for guest
//             'total'            => $total,
//             'status'           => 'pending',
//             'payment_status'   => 'unpaid',
//             'payment_ref'      => $paymentRef,
//             'ordered_by'       => $isGuest ? $guest['name'] : $user['name'],
//             'guest_email'      => $isGuest ? $guest['email'] : null,
//             'guest_phone'      => $isGuest ? $guest['phone'] : null,
//             'delivery_address' => $isGuest
//                                     ? ($guest['address'] ?? 'N/A')
//                                     : ($user['address'] ?? 'N/A'),
//         ];
    
//         $orderId = $orderModel->create($orderData);
    
//         if (!$orderId) {
//             $_SESSION['error'] = "Unable to place order";
//             redirect('index.php?page=cart');
//             exit;
//         }
    
//         /**
//          * ============================
//          * SAVE ORDER ITEMS
//          * ============================
//          */
//         foreach ($cartItems as $item) {
//             $orderItemModel->add(
//                 $orderId,
//                 $item['id'],
//                 $item['quantity'],
//                 $item['price']
//             );
//         }
    
//         /**
//          * ============================
//          * PAYSTACK SESSION
//          * ============================
//          */
//         $_SESSION['paystack'] = [
//             'order_id'  => $orderId,
//             'reference' => $paymentRef,
//             'amount'    => $total * 100,
//             'email'     => $isGuest ? $guest['email'] : $user['email']
//         ];
    
//         redirect('index.php?page=checkout_payment');
//     }


    public function checkout()
    {
        requireLogin();

        // Redirect unauthenticated users
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = 'checkout';
            redirect('index.php?page=login');
            exit;
        }

        // Validate cart
        if (empty($_SESSION['cart'])) {
            $_SESSION['error'] = "Your cart is empty";
            redirect('index.php?page=cart');
            exit;
        }

        $cartItems = $_SESSION['cart'];
        $userId    = $_SESSION['user_id'];
       
        $orderModel     = new Order($this->mysqli);
        $orderItemModel = new OrderItem($this->mysqli);
        $userModel      = new User($this->mysqli);

        // Fetch user
        $user = $userModel->getById($userId);
        if (!$user) {
            $_SESSION['error'] = "User not found";
            redirect('index.php?page=cart');
            exit;
        }

        // Calculate total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Generate payment reference
        $paymentRef = 'FSB_' . uniqid();

        // ✅ Create order (PENDING)
        $orderId = $orderModel->create([
            'user_id'          => $userId,
            'total'            => $total,
            'status'           => 'pending',
            'payment_status'   => 'unpaid',
            'payment_ref'      => $paymentRef,
            'ordered_by'       => $user['name'],
            'delivery_address' => isset($user['address']) ? $user['address']: 'N/A'
        ]);
        // echo $orderId;
        // die;
        if (!$orderId) {
            $_SESSION['error'] = "Unable to place order";
            redirect('index.php?page=cart');
            exit;
        }

        // Save order items
        foreach ($cartItems as $item) {
            $orderItemModel->add(
                $orderId,
                $item['id'],
                $item['quantity'],
                $item['price']
            );
        }

        // Store Paystack data in session
        $_SESSION['paystack'] = [
            'order_id'  => $orderId,
            'reference' => $paymentRef,
            'amount'    => $total * 100
        ];

        // Redirect to checkout page (Paystack inline)
        redirect('index.php?page=checkout_payment');
    }

    private function initializePaystack($email, $reference, $amount)
    {
        $url = "https://api.paystack.co/transaction/initialize";

        $fields = [
            'email' => $email,
            'amount' => $amount * 100,
            'reference' => $reference,
            'callback_url' => BASE_URL . '/index.php?page=paystack_callback'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (!$result || !$result['status']) {
            $_SESSION['error'] = "Unable to initialize payment";
            redirect('index.php?page=cart');
        }

        header('Location: ' . $result['data']['authorization_url']);
        exit;
    }

    public function paystack_callback()
    {
        requireLogin();

        if (!isset($_GET['reference'], $_SESSION['paystack'])) {
            redirect('index.php?page=cart');
        }

        $reference = $_GET['reference'];
        $order_id  = $_SESSION['paystack']['order_id'];

        // Verify transaction
        $url = "https://api.paystack.co/transaction/verify/" . $reference;

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_HTTPHEADER     => [
                "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
                "Content-Type: application/json"
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
             // 🚨 TEMP FIX FOR SSL ERROR
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        // ❌ cURL failure
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);

            $_SESSION['error'] = "Payment verification failed: {$error}";
            redirect('index.php?page=cart');
            exit;
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // ❌ Invalid HTTP response
        if ($httpCode !== 200) {
            $_SESSION['error'] = "Payment verification failed (HTTP {$httpCode})";
            redirect('index.php?page=cart');
            exit;
        }

        $result = json_decode($response, true);

        // ❌ Invalid JSON or Paystack error
        if (
            !$result ||
            !isset($result['status'], $result['data']) ||
            $result['status'] !== true
        ) {
            $_SESSION['error'] = "Invalid payment response";
            redirect('index.php?page=cart');
            exit;
        }

        // ❌ Payment not successful
        if ($result['data']['status'] !== 'success') {
            $_SESSION['error'] = "Payment was not successful";
            redirect('index.php?page=cart');
            exit;
        }

        // ✅ OPTIONAL BUT STRONGLY RECOMMENDED
        // Validate amount and reference
        if (
            $result['data']['reference'] !== $reference ||
            (int)$result['data']['amount'] !== (int)$_SESSION['paystack']['amount']
        ) {
            $_SESSION['error'] = "Payment data mismatch detected";
            redirect('index.php?page=cart');
            exit;
        }

        // ✅ PAYMENT VERIFIED SUCCESSFULLY

        // Save payment
        $paymentModel = new Payment($this->mysqli);
        $orderModel   = new Order($this->mysqli);
        
        $paymentModel->create(
            $_SESSION['user_id'],
            $reference,
            $result['data']['amount'] / 100,
            'success'
        );

        // Update order
        $orderModel->updatePayment($order_id, 'paid', $reference);

        // Clear cart
        unset($_SESSION['cart'], $_SESSION['paystack']);
        $_SESSION['cart'] = [];

        $_SESSION['success'] = "Payment successful! Order placed.";
        redirect('index.php?page=dashboard');
    }

 

    public function orders()
    {
        requireLogin();

        $orderModel     = new Order($this->mysqli);
        $orderItemModel = new OrderItem($this->mysqli);

        $rawOrders = $orderModel->getByUser($_SESSION['user_id']);

        $orders = [];

        foreach ($rawOrders as $o) {
            
                if (!isset($o['id'])) continue;
            $orders[] = [
                'order' => $o,
                'items' => $orderItemModel->getByOrder($o['id']),
                'total' => $orderItemModel->getTotalAmount($o['id'])
            ];
        }

        require BASE_PATH . '/views/customer/orders.php';
    }

    // public function orders(){
    //      requireLogin();
    //     // if(!isset($_SESSION['user_id'])) redirect('index.php?page=login');
    //     $orderModel=new Order($this->mysqli);
    //     $orderItemModel=new OrderItem($this->mysqli);

    //     $orders=$orderModel->getByUser($_SESSION['user_id']);
    //     require 'views/customer/orders.php';
    // }


    // Initialize payment
    public function pay() {
        $email = isset($_POST['email']) ? $_POST['email'] : '';

        $amount = $this->cart->getTotal() * 100; // Paystack amount in kobo
       
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.paystack.co/transaction/initialize",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode([
                'email' => $email,
                'amount' => $amount,
                'callback_url' => BASE_URL . "index.php?page=verify_payment"
            ]),
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
                "Content-Type: application/json"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            die("cURL Error: $err");
        }

        $res = json_decode($response, true);
        if ($res['status']) {
            header("Location: " . $res['data']['authorization_url']);
            exit;
        } else {
            echo "Payment initialization failed: " . $res['message'];
        }
    }

    // Verify payment
    public function verify() {
        $reference = isset($_GET['reference'] ) ? $_GET['reference']  : '';
        if (!$reference) {
            die("No reference supplied");
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.paystack.co/transaction/verify/$reference",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . PAYSTACK_SECRET_KEY
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            die("cURL Error: $err");
        }

        $res = json_decode($response, true);

        if ($res['data']['status'] === 'success') {
            // Save order to DB
            $order_id = $this->mysqli->order->create([
                'user_id' => isset($_SESSION['user_id']) ? $_SESSION['user_id']: '',
                'amount' => $res['data']['amount']/100,
                'reference' => $reference,
                'status' => 'paid'
            ]);

            // Clear cart
            $this->cart->clear();

            echo "Payment Successful! Order ID: $order_id";
        } else {
            echo "Payment failed or not completed.";
        }
    }
    
    
    public function payOrder() {
        requireLogin();
        $order_id = isset($_POST['order_id']) ? $_POST['order_id']: 0;
        if (!$order_id) {
            $_SESSION['error'] = "Invalid order";
            redirect('index.php?page=dashboard');
            exit;
        }

        $orderItemModel = new OrderItem($this->mysqli);
        $userModel = new User($this->mysqli);
        $user = $userModel->getById($_SESSION['user_id']);

        // Redirect to Paystack
        //$orderItemModel = $orderItemModel->payNow($order_id, $user['email']);
        $orderItemModel->payNow($order_id, $user['email']);
    }
    public function viewOrder($order_id) {
        requireLogin();

        $orderModel = new Order($this->mysqli);
        $orderItemModel = new OrderItem($this->mysqli);
        $userModel = new User($this->mysqli);

        $order = $orderModel->getById($order_id);
        if (!$order) {
            $_SESSION['error'] = "Order not found";
            redirect('index.php?page=dashboard');
            exit;
        }

        // Only manager or admin can view
        if ($order['user_id'] != $_SESSION['user_id'] && !in_array($_SESSION['role'] ?? '', ['admin', 'manager'], true))
        {
        $_SESSION['error'] = "Unauthorized access";
            redirect('index.php?page=dashboard');
            exit;
        }

        $orderItems = $orderItemModel->getByOrder($order_id);
        $totalAmount = $orderItemModel->getTotalAmount($order_id);
        $user = $userModel->getById($order['user_id']);

        require __DIR__ . '/../views/orders/view_order.php';
    }

    public function checkoutPayment()
    {
        requireLogin();
        $userModel = new User($this->mysqli);
        $user      = $userModel->getById($_SESSION['user_id']);

        $email = $user['email'];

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
        require_once 'views/customer/checkout_payment.php';
    }

    // public function updateStatus()
    // {
    //     // Allow POST only
    //     if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    //         redirect('index.php?page=orders');
    //         exit;
    //     }

    //     $orderId = (int)($_POST['order_id'] ?? 0);
    //     $status  = $_POST['status'] ?? '';

    //     $allowedStatuses = ['pending', 'processing', 'delivered'];

    //     // Validate input
    //     if ($orderId <= 0 || !in_array($status, $allowedStatuses, true)) {
    //         $_SESSION['error'] = 'Invalid order or status';
    //         redirect('index.php?page=orders');
    //         exit;
    //     }

    //     // Update using model ONLY
    //     if ($this->orderModel->updateStatus($orderId, $status)) {
    //         $_SESSION['success'] = "Order status updated to <b>" . ucfirst($status) . "</b>";
    //     } else {
    //         $_SESSION['error'] = "Failed to update order status";
    //     }

    //     redirect('index.php?page=orders');
    //     exit;
    // }
    
    public function deleteOrder(): void
    {
        requireLogin();

        // 🔐 Only admins can delete orders
        // if (($_SESSION['role'] ?? '') !== 'Admin') {
        //     $_SESSION['error'] = 'Unauthorized access';
        //     redirect('index.php?page=dashboard');
        //     exit;
        // }

        // ✅ Validate order ID
        $orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if ($orderId <= 0) {
            $_SESSION['error'] = 'Invalid order selected';
            redirect('index.php?page=admin_orders');
            exit;
        }

        // Fetch order first
        $order = $this->orderModel->getById($orderId);
        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            redirect('index.php?page=admin_orders');
            exit;
        }

        // Delete order items first (if any)
        $orderItemModel = new OrderItem($this->mysqli);
        $orderItemModel->deleteByOrder($orderId);

        // Delete the order itself
        if ($this->orderModel->delete($orderId)) {
            $_SESSION['success'] = 'Order deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete order';
        }

        redirect('index.php?page=admin_orders');
    }

    public function updateStatus(): void
    {
        // 🔒 Allow POST only
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=orders');
            exit;
        }

        requireLogin();

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $status  = trim($_POST['status'] ?? '');

        $allowedStatuses = ['pending', 'processing', 'delivered'];

        // ❌ Validate input
        if ($orderId <= 0 || !in_array($status, $allowedStatuses, true)) {
            $_SESSION['error'] = 'Invalid order or status';
            redirect('index.php?page=orders');
            exit;
        }

        // 🔍 Fetch order first
        $order = $this->orderModel->getById($orderId);

        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            redirect('index.php?page=orders');
            exit;
        }

        // ❌ Block update if payment not completed
        if (($order['payment_status'] ?? '') !== 'paid') {
            $_SESSION['error'] = 'Order must be paid before updating status';
            redirect('index.php?page=orders');
            exit;
        }

        // ❌ Prevent status downgrade
        $currentStatus = $order['status'] ?? 'pending';
        $statusFlow = ['pending' => 1, 'processing' => 2, 'delivered' => 3];

        if ($statusFlow[$status] < $statusFlow[$currentStatus]) {
            $_SESSION['error'] = 'Cannot revert order status';
            redirect('index.php?page=orders');
            exit;
        }

        // ✅ Update status
        if ($this->orderModel->updateStatus($orderId, $status)) {
            $_SESSION['success'] = "Order status updated to <b>" . ucfirst($status) . "</b>";
        } else {
            $_SESSION['error'] = 'Failed to update order status';
        }

        redirect('index.php?page=orders');
        exit;
    }

}
