<?php
header('Content-Type: application/json');
 $host = 'localhost';
 $db   = 'rachab_portfolio';
 $user = 'root';
 $pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) { 
        echo json_encode(['status' => 'error', 'message' => 'No data received']);
        exit; 
    }

    $type = $data['type'];
    $id = $data['id'];
    
    // Map types to your actual table names
    if ($type === 'work') $table = 'works';
    elseif ($type === 'blog') $table = 'blogs';
    elseif ($type === 'message') $table = 'contacts'; // Added for messages
    else $table = '';

    if (!empty($table)) {
        $stmt = $pdo->prepare("DELETE FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid type']);
    }

} catch(PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>