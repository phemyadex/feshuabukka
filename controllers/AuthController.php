<?php
// var_dump(file_exists(__DIR__ . '/../views/auth/login.php'));
// die;
require_once 'helpers/functions.php';
require_once 'helpers/otp.php';
require_once 'helpers/hauth.php';
require_once 'helpers/EmailTemplates.php';
require_once 'helpers/SMS.php';
require_once __DIR__ . '/../config/config.php';

class AuthController {
    
    public function register() {
        global $mysqli;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name     = clean($_POST['name']);
            $email    = clean($_POST['email']);
            $phone    = clean($_POST['phone']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role     = 'customer';
            $token    = bin2hex(random_bytes(16));
            $otp      = generate_otp();

            // ===== Check for duplicate email =====
            $stmt = $mysqli->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $_SESSION['error'] = "Email already registered!";
                redirect('index.php?page=register');
            }
            $stmt->close();

            // ===== Check for duplicate phone =====
            $stmt = $mysqli->prepare("SELECT id FROM users WHERE phone=? LIMIT 1");
            $stmt->bind_param("s", $phone);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $_SESSION['error'] = "Phone number already registered!";
                redirect('index.php?page=register');
            }
            $stmt->close();

            // ===== Insert new user =====
            $sql = "INSERT INTO users 
                    (name, email, password, role, phone, email_verification_token, phone_otp)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $mysqli->prepare($sql);
            if (!$stmt) {
                die("SQL Prepare Failed: " . $mysqli->error);
            }

            $sms = new SMS();
            $normalizedPhone = $sms->normalizePhone($phone);

            if (!$normalizedPhone) {
                $_SESSION['error'] = "Invalid phone number format";
                redirect('index.php?page=register');
                exit;
            }


            $stmt->bind_param(
                "sssssss",
                $name,
                $email,
                $password,
                $role,
                //$phone,
                $normalizedPhone,
                $token,
                $otp
            );

            if ($stmt->execute()) {
                // Send email verification
                //sendVerificationEmail($email, $name, $token);
                $emailSent = sendVerificationEmail($email, $name, $token);

                if (!$emailSent) {
                    error_log("Email failed to send to $email");
                }

                // Send SMS OTP
                
               //$sms = new SMS();
                // $sms = new SMS();
                // $normalizedPhone = $sms->normalizePhone($phone);                

               //$sms->sendOTP($phone, $otp);
               
                if (!$sms->sendOTP($normalizedPhone, $otp)) {
                    $_SESSION['error'] = "OTP could not be sent. Please try again.";
                    redirect('index.php?page=register');
                    exit;
                }

                $_SESSION['success'] = "Account created! Verify email & phone.";
                redirect('index.php?page=verify_email');
            } else {
                $_SESSION['error'] = "Registration failed!";
            }

            $stmt->close();
        }

        require __DIR__ . '/../views/auth/register.php';
    }

    public function login() {
        global $mysqli;
        requireGuest();
        if (isLoggedIn()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $email=clean($_POST['email']);
            $password=$_POST['password'];
            $stmt=$mysqli->prepare("SELECT id,password,role,is_email_verified,otp_verified FROM users WHERE email=?");
            $stmt->bind_param("s",$email);
            $stmt->execute();
            $stmt->store_result();
            if($stmt->num_rows>0){
                $stmt->bind_result($id,$hash,$role,$email_verified,$otp_verified);
                $stmt->fetch();
                if(password_verify($password,$hash)){
                    if(!$email_verified){ $_SESSION['error']="Verify email"; redirect('index.php?page=verify_email'); }
                    if(!$otp_verified){ $_SESSION['error']="Verify OTP"; redirect('index.php?page=verify_otp'); }
                    $_SESSION['user_id']=$id;
                    $_SESSION['role']=$role;
                    $_SESSION['email'] = $email;
                    $mysqli->query("UPDATE users SET last_login=NOW() WHERE id=$id");
                    redirect('index.php?page=dashboard');
                }else $_SESSION['error']="Wrong password";
            }else $_SESSION['error']="User not found";
        }
        require 'views/auth/login.php';
    }

    public function verify_email(){
        global $mysqli;
        if(isset($_GET['token'])){
            $token=clean($_GET['token']);
            $stmt=$mysqli->prepare("UPDATE users SET is_email_verified=1,email_verification_token=NULL WHERE email_verification_token=?");
            $stmt->bind_param("s",$token); $stmt->execute();
            $_SESSION['success']="Email verified! Login now."; redirect('index.php?page=login');
        }
        require 'views/auth/verify_email.php';
    }

    
    public function verify_otp() {
        global $mysqli;
        
        requireLogin();
        // if (!isset($_SESSION['user_id'])) {
        //     redirect('index.php?page=login');
        // }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = clean($_POST['otp']);
            $user_id = $_SESSION['user_id'];

            $stmt = $mysqli->prepare("SELECT phone_otp FROM users WHERE id=?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->bind_result($db_otp);
            $stmt->fetch();

            if ($otp === $db_otp) {
                $mysqli->query("UPDATE users SET otp_verified=1, phone_otp=NULL WHERE id=$user_id");
                $_SESSION['success'] = "OTP Verified!";
                redirect('index.php?page=dashboard');
            } else {
                $_SESSION['error'] = "Invalid OTP";
            }
        }

        require __DIR__ . '/../views/auth/verify_otp.php';
    }

    public function logout(){ 
        logoutUser();
    }
}
