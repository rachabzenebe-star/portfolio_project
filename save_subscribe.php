<?php
 $dsn = 'mysql:host=localhost;dbname=rachab_portfolio;charset=utf8';
 $username = 'root';
 $password = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Receive email input
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if (empty($email)) {
        echo "Error: Email is required";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Error: Invalid email format";
        exit;
    }

    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create tables if not exist
        $conn->exec("CREATE TABLE IF NOT EXISTS subscribers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(191) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $conn->exec("CREATE TABLE IF NOT EXISTS contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(191) NOT NULL,
            email VARCHAR(191) NOT NULL,
            message TEXT NOT NULL,
            is_subscribed TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // --- CHANGE STARTS HERE ---
        // Check if email already exists
        $checkStmt = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
        $checkStmt->execute([$email]);

        if ($checkStmt->rowCount() > 0) {
            // Email found, return specific message
            echo "Exists";
            exit;
        }

        // If not exists, insert new email
        $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $stmt->execute([$email]);

        // Update contacts table if this email exists there
        $updateStmt = $conn->prepare("UPDATE contacts SET is_subscribed = 1 WHERE email = ?");
        $updateStmt->execute([$email]);

        echo "Success";
        // --- CHANGE ENDS HERE ---

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Error: Invalid request";
}
?>