<?php
    require_once __DIR__ . '/../helpers/SMS.php';
    require_once 'helpers/otp.php';
    require_once 'helpers/EmailTemplates.php';
class User {
    private $mysqli;
    
    
    public function __construct($mysqli) {
        if (!$mysqli) {
            throw new Exception('Database connection is null');
        }
        $this->mysqli = $mysqli;
        $this->sms = new SMS();
    }

    // Get all customers
    public function getAllCustomers(){
        $result = $this->mysqli->query("SELECT * FROM users WHERE role='customer' ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get all staff
    public function getAllStaff(){
        $result = $this->mysqli->query("SELECT * FROM users WHERE role='staff' ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get user by ID
    public function getById($id){
        $stmt = $this->mysqli->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Get user by email
    public function getByEmail($email){
        $stmt = $this->mysqli->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Create new user (registration)
    public function create($name, $email, $password, $role, $phone, $email_token, $otp){
        $stmt = $this->mysqli->prepare("INSERT INTO users (name,email,password,role,phone,email_verification_token,phone_otp) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssii",$name,$email,$password,$role,$phone,$email_token,$otp);
        return $stmt->execute();
    }

    // Verify email
    public function verifyEmail($token){
        $stmt = $this->mysqli->prepare("UPDATE users SET is_email_verified=1, email_verification_token=NULL WHERE email_verification_token=?");
        $stmt->bind_param("s",$token);
        return $stmt->execute();
    }

    // Verify OTP
    public function verifyOTP($user_id, $otp){
        $stmt = $this->mysqli->prepare("SELECT phone_otp FROM users WHERE id=?");
        $stmt->bind_param("i",$user_id);
        $stmt->execute();
        $stmt->bind_result($db_otp);
        $stmt->fetch();
        if($otp === $db_otp){
            $this->mysqli->query("UPDATE users SET otp_verified=1, phone_otp=NULL WHERE id=$user_id");
            return true;
        }
        return false;
    }

    // Update last login
    public function updateLastLogin($user_id){
        $this->mysqli->query("UPDATE users SET last_login=NOW() WHERE id=$user_id");
    }

    // Update role (e.g., staff promotion)
    public function updateRole($user_id, $role){
        $stmt = $this->mysqli->prepare("UPDATE users SET role=? WHERE id=?");
        $stmt->bind_param("si",$role,$user_id);
        return $stmt->execute();
    }

    // Update user info
    // public function updateUser($user_id, $name, $email, $phone, $is_email_verified, $otp_verified ){
    //     // Normalize & validate phone
    //     $phone = $this->sms->normalizePhone($phone);
    //     if ($phone === false) {
    //         return "Invalid phone number. Use international format e.g. +2348012345678";
    //     }

    //     $stmt = $this->mysqli->prepare("UPDATE users SET name=?, email=?, phone=?, is_email_verified = ?, otp_verified = ?  WHERE id=?");
    //     $stmt->bind_param("sssiii",$name,$email,$phone,$user_id);
    //     return $stmt->execute();
    // }

    public function updateUser(
    int $id,
    string $name,
    string $email,
    string $phone,
    string $role,
    int $is_email_verified,
    int $otp_verified
    ) {
        $stmt = $this->mysqli->prepare(
            "UPDATE users 
            SET name = ?, email = ?, phone = ?, role = ?, 
                is_email_verified = ?, otp_verified = ?
            WHERE id = ?"
        );

        $stmt->bind_param(
            "ssssiii",
            $name,
            $email,
            $phone,
            $role,
            $is_email_verified,
            $otp_verified,
            $id
        );

        return $stmt->execute();
    }

    // Delete user
    public function delete($user_id){
        $stmt = $this->mysqli->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i",$user_id);
        return $stmt->execute();
    }

    public function getAllUsers() {
        $sql = "SELECT id, name, email, phone, role FROM users";
        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt) return [];
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

     function admincreate($name, $email, $phone, $password, $role)
    {
        // Normalize & validate phone
        $phone = $this->sms->normalizePhone($phone);
        if ($phone === false) {
            return "Invalid phone number. Use international format e.g. +2348012345678";
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $is_email_verified = 1;
        $otp_verified = 1;

        $stmt = $this->mysqli->prepare(
            "INSERT INTO users 
            (name, email, phone, password, role, is_email_verified, otp_verified)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            return $this->mysqli->error;
            //  echo ($this->mysqli->error);
            //     exit; 
        }

        $stmt->bind_param(
            "sssssii", 
            $name,
            $email,
            $phone,
            $hashedPassword,
            $role,
            $is_email_verified,
            $otp_verified
        );
        if (!$stmt->execute()) {
            die($stmt->error);
        }

        return $stmt->execute();
    }

    
}
