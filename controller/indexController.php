<?php
require_once __DIR__ . '/../model/messageModel.php'; 

$searchResult = null;
$codeStatus = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['name']) && !empty($_POST['message'])) {
        $name = strip_tags(trim($_POST['name']));
        $message = strip_tags(trim($_POST['message']));

        if ($name === '' || $message === '') {
            $codeStatus = false;
            echo 'В одном из полей только пробелы!';
        } else {
            addMessage($name, $message);
        } 
    }
    
    if (!empty($_POST['search'])) {
        $search = strip_tags(trim($_POST['search']));
        $searchResult = searchMessages($search);
    }
    
}

$allMessages = getAllMessages();
require __DIR__ . '/../view/indexView.php';