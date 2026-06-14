<?php
/**
 * POST MODEL — handles fetching, creating, updating, deleting posts.
 */
require_once __DIR__ . '/../config/database.php';

class Post {
    public static function all(): array {
        $db = getDB();
        $result = $db->query("SELECT posts.*, users.username, users.avatar FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC");
        $posts = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $posts[] = $row;
        }
        return $posts;
    }

    public static function findByUserId(int $userId): array {
        $db = getDB();
        $stmt = $db->prepare("SELECT posts.*, users.username, users.avatar FROM posts JOIN users ON posts.user_id = users.id WHERE posts.user_id = :user_id ORDER BY posts.created_at DESC");
        $stmt->bindValue(':user_id', $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $posts = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $posts[] = $row;
        }
        return $posts;
    }

    public static function findById(int $id): ?array {
        $db = getDB();
        $stmt = $db->prepare("SELECT posts.*, users.username, users.avatar FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $post = $result->fetchArray(SQLITE3_ASSOC);
        return $post ?: null;
    }

    public static function create(int $userId, string $title, string $content): int {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO posts (user_id, title, content) VALUES (:user_id, :title, :content)");
        $stmt->bindValue(':user_id', $userId, SQLITE3_INTEGER);
        $stmt->bindValue(':title', $title, SQLITE3_TEXT);
        $stmt->bindValue(':content', $content, SQLITE3_TEXT);
        $stmt->execute();
        return $db->lastInsertRowID();
    }

    public static function update(int $id, int $userId, string $title, string $content): bool {
        $db = getDB();
        $stmt = $db->prepare("UPDATE posts SET title = :title, content = :content, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND user_id = :user_id");
        $stmt->bindValue(':title', $title, SQLITE3_TEXT);
        $stmt->bindValue(':content', $content, SQLITE3_TEXT);
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->bindValue(':user_id', $userId, SQLITE3_INTEGER);
        $stmt->execute();
        return $db->changes() > 0;
    }

    public static function delete(int $id, int $userId): bool {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM posts WHERE id = :id AND user_id = :user_id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->bindValue(':user_id', $userId, SQLITE3_INTEGER);
        $stmt->execute();
        return $db->changes() > 0;
    }

    public static function count(): int {
        $db = getDB();
        $result = $db->query("SELECT COUNT(*) as total FROM posts");
        $row = $result->fetchArray(SQLITE3_ASSOC);
        return (int)$row['total'];
    }
}
