<?php
/**
 * AUTH CONTROLLER — login, register, logout.
 */
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public static function loginForm(): void {
        require __DIR__ . '/../views/auth/login.php';
    }

    public static function login(): void {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            setFlash('error', 'Please fill in all fields.');
            redirect('/login');
        }

        $user = User::login($email, $password);

        if ($user) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];
            setFlash('success', 'Welcome back, ' . $user['username'] . '!');
            redirect('/feed');
        } else {
            setFlash('error', 'Invalid email or password.');
            redirect('/login');
        }
    }

    public static function registerForm(): void {
        require __DIR__ . '/../views/auth/register.php';
    }

    public static function register(): void {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            setFlash('error', 'Please fill in all fields.');
            redirect('/register');
        }

        if (strlen($username) < 3) {
            setFlash('error', 'Username must be at least 3 characters.');
            redirect('/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
            redirect('/register');
        }

        if (strlen($password) < 6) {
            setFlash('error', 'Password must be at least 6 characters.');
            redirect('/register');
        }

        if ($password !== $confirm) {
            setFlash('error', 'Passwords do not match.');
            redirect('/register');
        }

        if (User::findByEmail($email)) {
            setFlash('error', 'This email is already registered.');
            redirect('/register');
        }

        if (User::findByUsername($username)) {
            setFlash('error', 'This username is already taken.');
            redirect('/register');
        }

        $userId = User::create($username, $email, $password);

        $_SESSION['user_id']  = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['email']    = $email;

        setFlash('success', 'Account created! Welcome, ' . $username . '!');
        redirect('/feed');
    }

    public static function logout(): void {
        session_destroy();
        setFlash('success', 'You have been logged out.');
        redirect('/login');
    }
}
