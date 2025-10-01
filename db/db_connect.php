<?php


function dbConnect () 
{
    static $pdo = null;

    if ( $pdo === null) {
        try {

        $pdo = new PDO('mysql:host=localhost; dbname=test; charset=utf8mb4', 'root','');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
        
            echo "Произошла ошибка при работе с базой данных: " . $e->getMessage();
            return null;
        }
}

return $pdo; 
}

?>