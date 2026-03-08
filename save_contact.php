<?php
 $dsn = 'mysql:host=localhost;dbname=rachab_portfolio;charset=utf8';
 $username = 'root';
 $password = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    if (empty($name) || empty($email) || empty($message)) {
        echo "Error: Please fill in all fields";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Error: Please enter a valid email";
        exit;
    }

    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $conn->exec("CREATE TABLE IF NOT EXISTS contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            is_subscribed TINYINT(1) DEFAULT 0,  
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 2. Insert data (Default is_subscribed to 0/False for contact form)
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message, is_subscribed) VALUES (?, ?, ?, 0)");
        $result = $stmt->execute([$name, $email, $message]);

        if ($result) {
            echo "Success";
        } else {
            echo "Error: Could not save message";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Error: Invalid request";
}
?>