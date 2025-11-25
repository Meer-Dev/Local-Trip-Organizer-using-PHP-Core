<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../models/User.php';

/**
 * Authentication Controller
 * Handles user registration, login, and authentication
 */
class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    /**
     * Show login page
     */
    public function showLogin() {
        if (isLoggedIn()) {
            redirect('index.php?page=dashboard');
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    /**
     * Show registration page
     */
    public function showRegister() {
        if (isLoggedIn()) {
            redirect('index.php?page=dashboard');
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }
    
    /**
     * Handle login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=login');
        }
        
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($email) || empty($password)) {
            setFlash('error', 'Please fill in all fields');
            redirect('index.php?page=login');
        }
        
        $user = $this->userModel->login($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            
            if ($user['is_admin']) {
                redirect('index.php?page=admin_dashboard');
            } else {
                redirect('index.php?page=dashboard');
            }
        } else {
            setFlash('error', 'Invalid email or password');
            redirect('index.php?page=login');
        }
    }
    
    /**
     * Handle registration
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=register');
        }
        
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $phone = sanitize($_POST['phone'] ?? '');
        
        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            setFlash('error', 'Please fill in all required fields');
            redirect('index.php?page=register');
        }
        
        if (!isValidEmail($email)) {
            setFlash('error', 'Please enter a valid email address');
            redirect('index.php?page=register');
        }
        
        if (strlen($password) < 6) {
            setFlash('error', 'Password must be at least 6 characters');
            redirect('index.php?page=register');
        }
        
        if ($password !== $confirm_password) {
            setFlash('error', 'Passwords do not match');
            redirect('index.php?page=register');
        }
        
        if ($this->userModel->emailExists($email)) {
            setFlash('error', 'Email already registered');
            redirect('index.php?page=register');
        }
        
        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'phone' => $phone
        ];
        
        $user_id = $this->userModel->register($data);
        
        if ($user_id) {
            setFlash('success', 'Registration successful! Please login.');
            redirect('index.php?page=login');
        } else {
            setFlash('error', 'Registration failed. Please try again.');
            redirect('index.php?page=register');
        }
    }
    
    /**
     * Handle logout
     */
    public function logout() {
        session_destroy();
        setFlash('success', 'You have been logged out successfully');
        redirect('index.php?page=login');
    }
    
    /**
     * Show profile page
     */
    public function showProfile() {
        requireLogin();
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        require_once __DIR__ . '/../views/user/profile.php';
    }
    
    /**
     * Update profile
     */
    public function updateProfile() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=profile');
        }
        
        $name = sanitize($_POST['name']);
        $phone = sanitize($_POST['phone'] ?? '');
        
        $data = [
            'name' => $name,
            'phone' => $phone
        ];
        
        // Handle profile image upload
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $image_path = uploadFile($_FILES['profile_image'], 'profiles');
            if ($image_path) {
                $data['profile_image'] = $image_path;
            }
        }
        
        if ($this->userModel->updateProfile($_SESSION['user_id'], $data)) {
            $_SESSION['user_name'] = $name;
            setFlash('success', 'Profile updated successfully');
        } else {
            setFlash('error', 'Failed to update profile');
        }
        
        redirect('index.php?page=profile');
    }
}
?>
