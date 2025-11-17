<?php

namespace App\Models;
use PDO;

class Post
{
    public static function connect()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $db   = getenv('DB_NAME') ?: 'authboard';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';

        $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";

        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public static function create($userId, $content, $image)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, content, image) VALUES (?, ?, ?)");
        return $stmt->execute([$userId, $content, $image]);
    }

    public static function all()
    {
        $pdo = self::connect();

        $sql = "
            SELECT p.*, u.name 
            FROM posts p 
            JOIN users u ON u.id = p.user_id
            ORDER BY p.id DESC
        ";
        $q = $pdo->query($sql);
        $posts = $q->fetchAll();

        $userId = $_SESSION['user']['id'] ?? 0;

        foreach ($posts as &$post) {

            // LIKE COUNT
            $st = $pdo->prepare("SELECT COUNT(*) AS total FROM likes WHERE post_id=?");
            $st->execute([$post['id']]);
            $post['like_count'] = $st->fetch()['total'];

            // USER LIKED?
            $st = $pdo->prepare("SELECT id FROM likes WHERE post_id=? AND user_id=?");
            $st->execute([$post['id'], $userId]);
            $post['liked'] = $st->rowCount() > 0;

            // COMMENTS
            $st = $pdo->prepare("
                SELECT c.*, u.name 
                FROM comments c
                JOIN users u ON c.user_id = u.id
                WHERE c.post_id = ?
                ORDER BY c.id ASC
            ");
            $st->execute([$post['id']]);
            $post['comments'] = $st->fetchAll();
        }

        return $posts;
    }

    public static function find($id)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function updatePost($id, $userId, $content)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("UPDATE posts SET content=? WHERE id=? AND user_id=?");
        return $stmt->execute([$content, $id, $userId]);
    }

    public static function deletePost($id, $userId)
    {
        $pdo = self::connect();
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id=? AND user_id=?");
        return $stmt->execute([$id, $userId]);
    }
}