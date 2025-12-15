<?php
require_once 'connect.php';

$name = htmlspecialchars($_POST['name'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$message = htmlspecialchars($_POST['message'] ?? '');

try{
    $stmt = $pdo->prepare(
        "INSERT INTO `user`(`name`, `email`, `message`) 
        VALUES (:name,:email,:message)"
    );
    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":message" => $message
    ]);
    echo "<p>Thanks, $name - your message has been sent</p>";
    echo "<a href='index.php'>Go Back</a>";
}catch(PDOException $e){
    echo "<p>Error: " . $e->getMessage() . "</p>";
    exit;
}