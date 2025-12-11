<?php
class AuthController {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
        session_start();
    }

    //Register User
    public function register() {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        //check if email exist
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if($stmt->rowCount() > 0) {
            die("Email already registered.");
        }

        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
        $token = bin2hex(random_bytes(16));

        $stmt = $this->db->prepare("
        INSERT INTO users (name, email, password, verification_token)
        VALUES (:name, :email, :password, :token)
        ");

        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hashed_pass,
            ':token' => $token
        ]);

        //Send verification email
        $verify_link = "http://localhost/invoicing-saas/public/index.php?action=verify&token=$token";
        $subject = "Verify Your Email";
        $message = "Hi $name, click the link to verify your email: $verify_link";
        $headers = "From: no-reply@invoicingsaas.com";

        mail($email, $subject, $message, $headers);

        echo"Registration successful! check your email to verify your account.";
    }

    //verify email
    public function verifyEmail() {
        $token = $_GET['token'] ?? '';
        if(!$token) die("Invalid token");

        $stmt = $this->db->prepare("
        UPDATE users
        SET email_verified = 1, verification_token = NULL
        WHERE verification_token = :token
        ");

        $stmt->execute([':token' => $token]);

        if($stmt->rowCount() > 0) {
            echo "Email verified! You can now <a href='index.php?action=login'>login</a>.";
        } else{
            echo "Invalid or expired verification link";
        }
    }

    //Login User
    public function login() {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        $stmt = $this->db->prepare("SELECT * from users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$user) die("Email not found");
        if(!$user['email_verified']) die("Please verify your email before logging in.");

        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            echo "Login successfully! Welcome, " . $user['name'];
        } else{
            die("Incorrect password.");
        }
    }

    //Logout User

    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }

    //Forget password

    public function forgetPassword() {
        $email = trim($_POST['email']);

        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$user) die("Email not found.");

        $token = bin2hex(random_bytes(16));

        $stmt = $this->db->prepare("UPDATE users SET reset_token = :token WHERE email = :email");
        $stmt->execute([':token' => $token], [':email' => $email]);

        $reset_link = "http://localhost/invoicing-saas/public/index.php?action=reset_password_form&token=$token";
        $subject = "Password Reset";
        $message = "Click this link to reset your password: $reset_link";
        $headers = "From: no-reply@invoicingsaas.com";

        mail($email, $subject, $message, $headers);

        echo "Password reset link sent to your mail.";
    }

    public function showResetForm() {
        $token = $_GET['token'] ?? '';
        if(!$token) die("Invalid token");
        require "./auth/reset_password.php";
    }

    //Reset password

    public function resetPassword() {
        $token = $_POST['token'];
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];

        if($password !== $password_confirm) die("Passwords do not match.");

        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("
        UPDATE users SET password = :password,  reset_token = NULL
        WHERE reset_token = :token
        ");
        $stmt->execute([':password' => $hashed_pass, ':token' => $token]);

        if($stmt->rowCount() > 0) {
            echo"Password reset successfully! You can now <a href='index.php?action=login'>login</a>.";
        } else{
            echo"Invalid or expired reset link";
        }
    }
}