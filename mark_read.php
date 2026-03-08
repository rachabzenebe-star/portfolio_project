<?php
// Simple script to mark all messages as read
 $host = 'localhost';
 $db   = 'rachab_portfolio';
 $user = 'root';
 $pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Update all unread messages to read
    $sql = "UPDATE contacts SET is_read = 1 WHERE is_read = 0";
    $pdo->exec($sql);
    
    echo "Success";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>