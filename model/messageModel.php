<?php
require_once __DIR__ . '/../db/db_connect.php';

function addMessage(string $userName, string $message): bool
{
    $pdo = dbConnect();

    $prepare = $pdo->prepare('SELECT id, name FROM users WHERE name = :name');
    if ($prepare->execute(['name' => $userName])) {
        $user = $prepare->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $user_id = $user['id'];
        } else {
            $prepare = $pdo->prepare('INSERT INTO users (name) VALUES (:name)');
            $prepare->execute(['name' => $userName]);
            $user_id = $pdo->lastInsertId();
        }

        $prepare2 = $pdo->prepare('INSERT INTO posts (user_id, message) VALUES (:user_id, :message)');
        return $prepare2->execute(['user_id' => $user_id, 'message' => $message]);
    }

    return false;
}

function searchMessages(string $str)
{
    $pdo = dbConnect();

    $prepare = $pdo->prepare('SELECT id, name FROM users WHERE LOWER(name) = LOWER(:str)');
    $prepare->execute(['str' => $str]);
    $user = $prepare->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $user_id = $user['id'];
        $prepare2 = $pdo->prepare('
            SELECT message, created_at 
            FROM posts 
            WHERE user_id = :user_id 
            ORDER BY created_at DESC 
            LIMIT 20
        ');
        $prepare2->execute(['user_id' => $user_id]);
        return $prepare2->fetchAll(PDO::FETCH_ASSOC);
    }

    return false;
}

function getAllMessages(): array
{
    $pdo = dbConnect();
    $sql = 'SELECT users.name, posts.message, posts.created_at
            FROM posts
            JOIN users ON posts.user_id = users.id
            ORDER BY posts.created_at DESC
            LIMIT 50';

    $pre = $pdo->prepare($sql);
    $pre->execute();

    return $pre->fetchAll(PDO::FETCH_ASSOC);
}
?>