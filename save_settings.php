<?php
require 'db.php';
header('Content-Type: application/json');

// Helper function to send JSON response
function respond($status, $message) {
    echo json_encode(['status' => $status, 'message' => $message]);
    exit;
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Initialize arrays for SQL update
    $updateFields = [];
    $params = [];

    // 1. Handle Text Inputs (Name, Age, Grade, Title, About Me, Email, Instagram)
    $textInputs = ['name', 'age', 'grade', 'title', 'about_me', 'email', 'instagram'];
    
    foreach ($textInputs as $input) {
        if (isset($_POST[$input])) {
            $updateFields[] = "`$input` = :$input";
            $params[$input] = $_POST[$input];
        }
    }

    // 2. Handle Profile Picture Upload
    if (isset($_FILES['profile_pic_file']) && $_FILES['profile_pic_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_pic_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed)) {
            // Create uploads directory if it doesn't exist
            if (!is_dir('uploads')) mkdir('uploads', 0777, true);
            
            $newFileName = 'profile_' . time() . '.' . $ext;
            $destination = 'uploads/' . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $updateFields[] = "`profile_pic` = :profile_pic";
                $params['profile_pic'] = $destination;
            } else {
                respond('error', 'Failed to move uploaded profile picture.');
            }
        } else {
            respond('error', 'Invalid file type for profile picture.');
        }
    }

    // 3. Handle CV Upload (Optional, included for completeness)
    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['cv_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            if (!is_dir('uploads')) mkdir('uploads', 0777, true);
            
            $newFileName = 'cv_' . time() . '.pdf';
            $destination = 'uploads/' . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $updateFields[] = "`cv_path` = :cv_path";
                $params['cv_path'] = $destination;
            }
        } else {
            respond('error', 'CV must be a PDF file.');
        }
    }

    // 4. Update Database
    if (!empty($updateFields)) {
        $sql = "UPDATE settings SET " . implode(', ', $updateFields) . " WHERE id = 1";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute($params);
            respond('success', 'Settings saved successfully!');
        } catch (PDOException $e) {
            respond('error', 'Database error: ' . $e->getMessage());
        }
    } else {
        respond('error', 'No data submitted.');
    }

} else {
    respond('error', 'Invalid request method.');
}
?>