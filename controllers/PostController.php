<?php
/**
 * POST CONTROLLER — feed, create, edit, delete posts.
 */
require_once __DIR__ . '/../models/Post.php';

class PostController {
    public static function feed(): void {
        $posts = Post::all();
        require __DIR__ . '/../views/posts/feed.php';
    }

    public static function createForm(): void {
        require __DIR__ . '/../views/posts/create.php';
    }

    public static function create(): void {
        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (empty($title) || empty($content)) {
            setFlash('error', 'Please fill in both title and content.');
            redirect('/posts/create');
        }

        Post::create(currentUserId(), $title, $content);
        setFlash('success', 'Post created successfully!');
        redirect('/feed');
    }

    public static function editForm(int $id): void {
        $post = Post::findById($id);

        if (!$post) {
            setFlash('error', 'Post not found.');
            redirect('/feed');
        }

        if ($post['user_id'] != currentUserId()) {
            setFlash('error', 'You can only edit your own posts.');
            redirect('/feed');
        }

        require __DIR__ . '/../views/posts/edit.php';
    }

    public static function update(int $id): void {
        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (empty($title) || empty($content)) {
            setFlash('error', 'Please fill in both title and content.');
            redirect("/posts/$id/edit");
        }

        $success = Post::update($id, currentUserId(), $title, $content);

        if ($success) {
            setFlash('success', 'Post updated!');
        } else {
            setFlash('error', 'Could not update post. Make sure you own it.');
        }

        redirect('/feed');
    }

    public static function delete(int $id): void {
        $success = Post::delete($id, currentUserId());

        if ($success) {
            setFlash('success', 'Post deleted.');
        } else {
            setFlash('error', 'Could not delete post. Make sure you own it.');
        }

        redirect('/feed');
    }
}
