<?php
/**
 * Front Controller / Router
 * PHP MVC Tutorial — Posting App
 */

session_start();

// ── Helpers ────────────────────────────────────────────────────────
require_once __DIR__ . '/config/helpers.php';

// ── Controllers ────────────────────────────────────────────────────
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/PostController.php';
require_once __DIR__ . '/controllers/ProfileController.php';


// ── Route Parsing ──────────────────────────────────────────────────
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');
if ($uri === '') $uri = '/';

$method = $_SERVER['REQUEST_METHOD'];

// ── Route Matching ─────────────────────────────────────────────────

// Root → redirect
if ($uri === '/') {
    if (isLoggedIn()) {
        header('Location: /feed');
    } else {
        header('Location: /login');
    }
    exit;
}

// Auth — Login
if ($uri === '/login') {
    if ($method === 'POST') {
        AuthController::login();
    } else {
        AuthController::loginForm();
    }
    exit;
}

// Auth — Register
if ($uri === '/register') {
    if ($method === 'POST') {
        AuthController::register();
    } else {
        AuthController::registerForm();
    }
    exit;
}

// Auth — Logout
if ($uri === '/logout') {
    AuthController::logout();
    exit;
}

// Feed
if ($uri === '/feed' && $method === 'GET') {
    requireLogin();
    PostController::feed();
    exit;
}

// Create Post
if ($uri === '/posts/create') {
    requireLogin();
    if ($method === 'POST') {
        PostController::create();
    } else {
        PostController::createForm();
    }
    exit;
}

// Edit Post — GET /posts/{id}/edit
if (preg_match('#^/posts/(\d+)/edit$#', $uri, $m)) {
    requireLogin();
    $id = (int) $m[1];
    if ($method === 'POST') {
        PostController::update($id);
    } else {
        PostController::editForm($id);
    }
    exit;
}

// Delete Post — POST /posts/{id}/delete
if (preg_match('#^/posts/(\d+)/delete$#', $uri, $m)) {
    requireLogin();
    if ($method === 'POST') {
        PostController::delete((int) $m[1]);
    }
    exit;
}

// Profile
if ($uri === '/profile') {
    requireLogin();
    ProfileController::index();
    exit;
}

// Profile Update
if ($uri === '/profile/update' && $method === 'POST') {
    requireLogin();
    ProfileController::update();
    exit;
}

// ── 404 ────────────────────────────────────────────────────────────
http_response_code(404);
echo '<!DOCTYPE html><html><head><title>404</title>';
echo '<script src="https://cdn.tailwindcss.com"></script></head>';
echo '<body class="bg-[#0f172a] text-white min-h-screen flex items-center justify-center">';
echo '<div class="text-center"><h1 class="text-6xl font-bold text-[#3b82f6] mb-4">404</h1>';
echo '<p class="text-slate-400 mb-6">Page not found.</p>';
echo '<a href="/" class="text-[#3b82f6] hover:text-blue-400 transition">&larr; Go Home</a></div></body></html>';
exit;
