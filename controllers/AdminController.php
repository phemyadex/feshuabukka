<?php
require_once 'models/Food.php';
require_once 'models/Category.php';
require_once 'models/Order.php';
require_once 'models/User.php';
require_once 'helpers/SMS.php';
require_once 'helpers/otp.php';
require_once 'helpers/EmailTemplates.php';

class AdminController {
    private $mysqli;
    public function __construct(){ global $mysqli; $this->mysqli=$mysqli; }

    public function dashboard(){
        $foodModel=new Food($this->mysqli);
        $categoryModel=new Category($this->mysqli);
        $orderModel=new Order($this->mysqli);
        $userModel=new User($this->mysqli);

        $foods=$foodModel->getAll();
        $categories=$categoryModel->getAll();
        $orders=$orderModel->getAll();
        $users=$userModel->getAllCustomers();

        require 'views/admin/dashboard.php';
    }

    public function foods()
    {
        // Fetch all foods
        $foodModel = new Food($this->mysqli);
        $foods = $foodModel->getAll();

        // Fetch all categories
        $categoryModel = new Category($this->mysqli);
        $categories = $categoryModel->getAll(); // returns array of ['id' =>..., 'name' =>...]

        require 'views/admin/foods.php';
    }
    public function categories(){
        $categoryModel=new Category($this->mysqli);
        $categories=$categoryModel->getAll();
        require 'views/admin/categories.php';
    }

    public function orders(){
        $orderModel=new Order($this->mysqli);
        $orders=$orderModel->getAll();
        require 'views/admin/orders.php';
    }

    public function users(){
        $userModel=new User($this->mysqli);
        $users=$userModel->getAllUsers();
        require 'views/admin/users.php';
    }

    
    public function addCategory() {
        // Handle POST submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';

            $categoryModel = new Category($this->mysqli);

            if (empty($name)) {
                $_SESSION['error'] = "Category name cannot be empty!";
            } elseif ($categoryModel->create($name)) {
                $_SESSION['success'] = "Category added successfully!";
            } else {
                $_SESSION['error'] = "Failed to add category! It might already exist.";
            }

            redirect('index.php?page=admin_categories');
            exit;
        }

        // Load categories for GET request
        $categoryModel = new Category($this->mysqli);
        $categories = $categoryModel->getAll(); // Make sure getAll() returns all categories

        require __DIR__ . '/../views/admin/categories.php';
    }



     public function deleteCategory() {
        if(!isset($_GET['id'])) redirect('index.php?page=admin_categories');
        $id = intval($_GET['id']);
        $model = new Category($this->mysqli);
        if($model->delete($id)) {
            $_SESSION['success'] = "Category deleted!";
        } else {
            $_SESSION['error'] = "Failed to delete category!";
        }
        redirect('index.php?page=admin_categories');
    }

     // ======== FOOD CRUD ========

     // Show all foods and categories
    public function adminFoods()
    {
        $categoryModel = new Category($mysqli);
        $categories = $categoryModel->getAll();
        $foodModel = new Food($mysqli);
        $foods = $foodModel->getAllWithCategory();
        require __DIR__ . '/../views/admin/admin_foods.php';

    }

    // Handle POST submission to add food
    public function addFood()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=admin_foods');
            exit;
        }

        $name        = trim(isset($_POST['name']) ? $_POST['name']: '');
        $price       = (float) (isset($_POST['price']) ? $_POST['price'] : 0);
        $category_id = (int) (isset($_POST['category_id']) ? $_POST['category_id']: 0);

        if ($name === '' || $price <= 0 || $category_id <= 0) {
            $_SESSION['food_error'] = 'All fields are required';
            redirect('index.php?page=admin_foods');
            exit;
        }

        // IMAGE HANDLING
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['food_error'] = 'Image is required';
            redirect('index.php?page=admin_foods');
            exit;
        }

        $file  = $_FILES['image'];
        //$finfo = new finfo(FILEINFO_MIME_TYPE);
        //$mime  = $finfo->file($file['tmp_name']);

        $allowed = ['image/jpeg','image/png','image/webp'];

        $mime = function_exists('mime_content_type')
            ? mime_content_type($_FILES['image']['tmp_name'])
            : $_FILES['image']['type'];

        if (!in_array($mime, $allowed)) {
            $_SESSION['error'] = 'Invalid image type';
            redirect('index.php?page=admin_foods');
            exit;
        }
        
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mime])) {
            $_SESSION['food_error'] = 'Invalid image type';
            redirect('index.php?page=admin_foods');
            exit;
        }

        $imageName = uniqid('food_', true) . '.' . $allowedTypes[$mime];
        $uploadDir = realpath(__DIR__ . '/../images') . '/uploads';

        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $destination = $uploadDir . '/' . $imageName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $_SESSION['food_error'] = 'Failed to upload image';
            redirect('index.php?page=admin_foods');
            exit;
        }

        // SAVE TO DATABASE
        try {
            $foodModel = new Food($this->mysqli);
            $foodModel->create($name, $price, $imageName, $category_id);
            $_SESSION['success'] = 'Food added successfully!';
        } catch (Exception $e) {
            // Show full SQL error for debugging
            $_SESSION['food_error'] = 'Database error: ' . $e->getMessage();
        }

        redirect('index.php?page=admin_foods');
        exit;
    }



    public function editFood()
    {
        if (!isset($_GET['id'])) {
            redirect('index.php?page=admin_foods');
            exit;
        }

        $id = (int) $_GET['id'];

        $foodModel = new Food($this->mysqli);
        $food = $foodModel->getById($id);

        if (!$food) {
            $_SESSION['error'] = 'Food not found';
            redirect('index.php?page=admin_foods');
            exit;
        }

        $categoryModel = new Category($this->mysqli);
        $categories = $categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name        = trim($_POST['name']);
            $price       = (float) $_POST['price'];
            $category_id = (int) $_POST['category_id'];

            // ✅ Keep old image by default
            $image = $food['image'];

            /* ================= IMAGE UPDATE ================= */
            if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

                $file = $_FILES['image'];

                // Secure MIME validation
                //$finfo = new finfo(FILEINFO_MIME_TYPE);
                //$mime  = $finfo->file($file['tmp_name']);
                
                $allowed = ['image/jpeg','image/png','image/webp'];

                $mime = function_exists('mime_content_type')
                    ? mime_content_type($_FILES['image']['tmp_name'])
                    : $_FILES['image']['type'];

                if (!in_array($mime, $allowed)) {
                    $_SESSION['error'] = 'Invalid image type';
                    redirect('index.php?page=admin_foods');
                    exit;
                }

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($allowedTypes[$mime])) {
                    $_SESSION['error'] = 'Invalid image type (JPG, PNG, WEBP only)';
                    redirect('index.php?page=admin_foods');
                    exit;
                }

                // Upload path
                $uploadDir = realpath(__DIR__ . '/../images') . '/uploads';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Generate filename
                $newImage = uniqid('food_', true) . '.' . $allowedTypes[$mime];
                $destination = $uploadDir . '/' . $newImage;

                if (!move_uploaded_file($file['tmp_name'], $destination)) {
                    $_SESSION['error'] = 'Image upload failed';
                    redirect('index.php?page=admin_foods');
                    exit;
                }

                // 🧹 Delete old image (optional but clean)
                if (!empty($food['image'])) {
                    $oldPath = $uploadDir . '/' . $food['image'];
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $image = $newImage;
            }
            /* ================================================= */

            if ($foodModel->update($id, $name, $price, $image, $category_id)) {
                $_SESSION['success'] = 'Food updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update food!';
            }

            redirect('index.php?page=admin_foods');
            exit;
        }

        require __DIR__ . '/../views/admin/edit_food.php';
    }

   
    public function deleteFood() {
        if(!isset($_GET['id'])) redirect('index.php?page=admin_foods');
        $id = intval($_GET['id']);
        $model = new Food($this->mysqli);
        if($model->delete($id)){
            $_SESSION['success'] = "Food deleted!";
        } else {
            $_SESSION['error'] = "Failed to delete food!";
        }
        redirect('index.php?page=admin_foods');
    }

    // ======== USER CRUD ========
 
    public function addUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            //$phone = trim($_POST['phone']);


            $phone = $sms->normalizePhone(trim($_POST['phone']));

            if (!$ $phone) {
                $_SESSION['error'] = "Invalid phone number format";
                redirect('index.php?page=register');
                exit;
            }



            $password = $_POST['password'];
            $role = isset($_POST['role']) ? $_POST['role']: 'customer';
            $is_email_verified = 1;
            $otp_verified = 1;
            $model = new User($this->mysqli);
            if($model->admincreate($name, $email, $phone, $password, $role, $is_email_verified, $otp_verified )){
                $_SESSION['success'] = "User added successfully!";
            } else {
                $_SESSION['error'] = "Failed to add user!";
               
            }
            redirect('index.php?page=admin_users');
        }
        require __DIR__ . '/../views/admin/add_user.php';
        exit;
    }

    // public function editUser() {
    //     if(!isset($_GET['id'])) redirect('index.php?page=admin_users');
    //     $id = intval($_GET['id']);
    //     $model = new User($this->mysqli);
    //     $user = $model->getById($id);
    //     $is_email_verified = 1;
    //     $otp_verified = 1;
    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         $name = trim($_POST['name']);
    //         $email = trim($_POST['email']);
    //         $phone = trim($_POST['phone']);
    //         $role = isset($_POST['role']) ? $_POST['role']: 'customer';

    //         if($model->updateUser($id, $name, $email, $phone, $role,  $role,$is_email_verified, $otp_verified)){
    //             $_SESSION['success'] = "User updated successfully!";
    //         } else {
    //             $_SESSION['error'] = "Failed to update user!";
    //         }
    //         redirect('index.php?page=admin_users');
    //     }

    //     require __DIR__ . '/../views/admin/edit_user.php';
    // }

    public function editUser()
    {
        if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','manager'])) {
            $_SESSION['error'] = 'Unauthorized access';
            redirect('index.php?page=login');
            exit;
        }

        if (!isset($_GET['id']) && !isset($_POST['id'])) {
            redirect('index.php?page=admin_users');
            exit;
        }

        $id = isset($_POST['id'])
            ? (int) $_POST['id']
            : (int) $_GET['id'];

        $model = new User($this->mysqli);
        $user  = $model->getById($id);

        if (!$user) {
            $_SESSION['error'] = 'User not found';
            redirect('index.php?page=admin_users');
            exit;
        }

        // 🔴 THIS PART WAS MISSING / WRONG
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name  = trim($_POST['name']);
            $email = trim($_POST['email']);
           // $phone = trim($_POST['phone']);

            $phone = $sms->normalizePhone(trim($_POST['phone']));

            if (!$ $phone) {
                $_SESSION['error'] = "Invalid phone number format";
                redirect('index.php?page=register');
                exit;
            }

            $role  = $_POST['role'] ?? 'customer';

            if ($name === '' || $email === '' || $phone === '') {
                $_SESSION['error'] = 'All fields are required';
                redirect("index.php?page=edit_user&id=$id");
                exit;
            }

            $updated = $model->updateUser(
                $id,
                $name,
                $email,
                $phone,
                $role,
                $is_email_verified,
                $otp_verified
            );

            if ($updated) {
                $_SESSION['success'] = 'User updated successfully';
            } else {
                $_SESSION['error'] = 'Update failed or no changes made';
            }

            redirect('index.php?page=admin_users');
            exit;
        }

        require __DIR__ . '/../views/admin/edit_user.php';
    }



    public function deleteUser() {
        if(!isset($_GET['id'])) redirect('index.php?page=admin_users');
        $id = intval($_GET['id']);
        $model = new User($this->mysqli);
        if($model->delete($id)){
            $_SESSION['success'] = "User deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete user!";
        }
        redirect('index.php?page=admin_users');
    }

    public function editCategory()
    {
        global $mysqli;

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id <= 0) {
            $_SESSION['error'] = 'Invalid category';
            redirect('index.php?page=admin_categories');
            exit;
        }

        $stmt = $mysqli->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $category = $stmt->get_result()->fetch_assoc();

        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            redirect('index.php?page=admin_categories');
            exit;
        }

        require 'views/admin/edit_category.php';
    }

    public function updateCategory()
    {
        global $mysqli;

        // 🔐 Authorization
        if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','manager'])) {
            $_SESSION['error'] = 'Unauthorized access';
            redirect('index.php?page=login');
            exit;
        }

        // Only allow POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error'] = 'Invalid request method';
            redirect('index.php?page=admin_categories');
            exit;
        }

        // Validate inputs
        $id   = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';

        if ($id <= 0 || $name === '') {
            $_SESSION['error'] = 'All fields are required';
            redirect('index.php?page=admin_categories');
            exit;
        }

        // Update category
        $stmt = $mysqli->prepare(
            "UPDATE categories SET name = ? WHERE id = ?"
        );
        $stmt->bind_param("si", $name, $id);

        if ($stmt->execute() && $stmt->affected_rows >= 0) {
            $_SESSION['success'] = 'Category updated successfully';
        } else {
            $_SESSION['error'] = 'No changes made or update failed';
        }

        $stmt->close();

        redirect('index.php?page=admin_categories');
        exit;
    }



}
