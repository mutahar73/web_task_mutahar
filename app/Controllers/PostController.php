<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Post;

class PostController extends Controller
{
    // Create form
    public function create()
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $this->view('posts/create.php', ['user' => $user]);
    }

    // Store new post
    public function store()
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $content = trim($_POST['content'] ?? '');
        if ($content === '') {
            Session::set('error', 'Post content cannot be empty.');
            header('Location: /create-post');
            exit;
        }

        $imagePath = null;

        if (!empty($_FILES['image']['name'])) {
            $fileName   = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = 'uploads/' . $fileName;

            if (move_uploaded_file(
                $_FILES['image']['tmp_name'],
                __DIR__ . '/../../public/' . $targetPath
            )) {
                $imagePath = $targetPath;
            }
        }

        Post::create($user['id'], $content, $imagePath);

        Session::set('success', 'Post created successfully!');
        header('Location: /posts');
        exit;
    }

    // Feed
    public function index()
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $posts = Post::all();

        $this->view('posts/index.php', [
            'user'  => $user,
            'posts' => $posts,
        ]);
    }

    // Like / Unlike
    public function like()
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $postId = (int)($_POST['post_id'] ?? 0);
        if (!$postId) {
            header('Location: /posts');
            exit;
        }

        $pdo = Post::connect();

        // already liked?
        $st = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
        $st->execute([$user['id'], $postId]);

        if ($st->fetch()) {
            // unlike
            $del = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?");
            $del->execute([$user['id'], $postId]);
        } else {
            // like
            $ins = $pdo->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
            $ins->execute([$user['id'], $postId]);
        }

        header('Location: /posts');
        exit;
    }

    // Add comment
    public function comment()
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $postId  = (int)($_POST['post_id'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        if (!$postId || $comment === '') {
            Session::set('error', 'Comment cannot be empty.');
            header('Location: /posts');
            exit;
        }

        $pdo = Post::connect();
        $st = $pdo->prepare("INSERT INTO comments (user_id, post_id, comment, created_at) VALUES (?, ?, ?, NOW())");
        $st->execute([$user['id'], $postId, $comment]);

        header('Location: /posts');
        exit;
    }

    // Edit form (using ?id=)
    public function edit()
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            header('Location: /posts');
            exit;
        }

        $post = Post::find($id);
        if (!$post || (int)$post['user_id'] !== (int)$user['id']) {
            Session::set('error', 'You cannot edit this post.');
            header('Location: /posts');
            exit;
        }

        $this->view('posts/edit.php', ['post' => $post]);
    }

    // Save updated post
    public function update()
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $id      = (int)($_POST['id'] ?? 0);
        $content = trim($_POST['content'] ?? '');

        if (!$id || $content === '') {
            Session::set('error', 'Content cannot be empty.');
            header('Location: /posts');
            exit;
        }

        Post::updatePost($id, $user['id'], $content);

        Session::set('success', 'Post updated successfully!');
        header('Location: /posts');
        exit;
    }

    // Delete
    public function delete()
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            header('Location: /posts');
            exit;
        }

        Post::deletePost($id, $user['id']);

        Session::set('success', 'Post deleted successfully!');
        header('Location: /posts');
        exit;
    }
}