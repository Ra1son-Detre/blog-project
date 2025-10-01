<?php


function tableCreate () {
$pdo = dbConnect();
// Создание таблицы users, если её нет
    $sql1 = "
    CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
    ) 
    ";

    // Создание таблицы posts, если её нет
    $sql2 = "
    CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
    )
    ";

    // Выполнить запросы
    $pdo->exec($sql1);
    $pdo->exec($sql2);
    return true;
}

?>