<?php
header('Content-Type: application/json');
 $host = 'localhost';
 $db   = 'rachab_portfolio';
 $user = 'root';
 $pass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $type = $_POST['type'];

        // Handle Image Upload -> image_path
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $file_name = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $target_dir . $file_name;
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
            $imagePath = $target_file;
        }

        // Handle Video Upload -> video_path
        $videoPath = '';
        if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $file_name = time() . '_' . basename($_FILES['video']['name']);
            $target_file = $target_dir . $file_name;
            move_uploaded_file($_FILES['video']['tmp_name'], $target_file);
            $videoPath = $target_file;
        }

        if ($type === 'work') {
            // Insert into 'works' table
            $stmt = $pdo->prepare("INSERT INTO works (title, description, category, image_path, video_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['title'], $_POST['description'], $_POST['category'], $imagePath, $videoPath]);
        } elseif ($type === 'blog') {
            // Insert into 'blogs' table
            $stmt = $pdo->prepare("INSERT INTO blogs (title, content, image_path, video_path) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_POST['title'], $_POST['content'], $imagePath, $videoPath]);
        }

        echo json_encode(['status' => 'success', 'message' => ucfirst($type) . ' uploaded successfully!']);

    } catch(PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
?>