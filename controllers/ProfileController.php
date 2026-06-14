<?php
/**
 * PROFILE CONTROLLER — view and update profile.
 */
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class ProfileController {
    public static function index(): void {
        $user  = User::findById(currentUserId());
        $posts = Post::findByUserId(currentUserId());
        require __DIR__ . '/../views/profile/index.php';
    }

    public static function update(): void {
        $username = trim($_POST['username'] ?? '');
        $bio      = trim($_POST['bio'] ?? '');

        if (empty($username)) {
            setFlash('error', 'Username cannot be empty.');
            redirect('/profile');
        }

        if (strlen($username) < 3) {
            setFlash('error', 'Username must be at least 3 characters.');
            redirect('/profile');
        }

        $existing = User::findByUsername($username);
        if ($existing && $existing['id'] != currentUserId()) {
            setFlash('error', 'This username is already taken.');
            redirect('/profile');
        }

        User::update(currentUserId(), ['username' => $username, 'bio' => $bio]);
        $_SESSION['username'] = $username;

        setFlash('success', 'Profile updated!');
        redirect('/profile');
    }
}
