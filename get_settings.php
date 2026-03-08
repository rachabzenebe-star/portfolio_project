<?php
require 'db.php';

// Fetch the settings (Assuming ID 1 for the admin)
 $stmt = $pdo->prepare("SELECT * FROM settings WHERE id = 1");
 $stmt->execute();
 $settings = $stmt->fetch(PDO::FETCH_ASSOC);

if ($settings) {
    echo json_encode($settings);
} else {
    echo json_encode(['error' => 'Settings not found']);
}
?>