<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

 $host = 'localhost';
 $db   = 'rachab_portfolio';
 $user = 'root';
 $pass = '';
 $charset = 'utf8mb4';

 $response = [];
 $searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC ];
    $pdo = new PDO($dsn, $user, $pass, $options);

    // 1. STATS
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM subscribers");
    $response['totalSubscribers'] = $stmt->fetch()['count'];

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts");
    $response['totalMessages'] = $stmt->fetch()['count'];

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts WHERE is_read = 0");
    $response['unreadMessageCount'] = $stmt->fetch()['count'];

    // 2. DASHBOARD LISTS (Last 24 Hours)
    $stmt = $pdo->query("SELECT id, name, email, message, created_at FROM contacts WHERE created_at >= NOW() - INTERVAL 1 DAY ORDER BY created_at DESC");
    $response['recentMessages'] = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT email, created_at FROM subscribers WHERE created_at >= NOW() - INTERVAL 1 DAY ORDER BY created_at DESC");
    $response['recentSubscribers'] = $stmt->fetchAll();

    // 3. RECENT UPLOADS (Using your table names: works, blogs)
    $stmt = $pdo->query("SELECT id, title, category, description, created_at FROM works ORDER BY id DESC LIMIT 5");
    $response['recentWorks'] = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT id, title, created_at FROM blogs ORDER BY id DESC LIMIT 5");
    $response['recentBlogs'] = $stmt->fetchAll();

    // 4. FULL DATA & SEARCH
    if (!empty($searchTerm)) {
        $like = "%$searchTerm%";
        $sql = "SELECT id, name, email, message, created_at FROM contacts WHERE name LIKE ? OR email LIKE ? OR message LIKE ? ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$like, $like, $like]);
        $response['allMessages'] = $stmt->fetchAll();

        $sql = "SELECT email, created_at FROM subscribers WHERE email LIKE ? ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$like]);
        $response['allSubscribers'] = $stmt->fetchAll();
    } else {
        $stmt = $pdo->query("SELECT id, name, email, message, created_at FROM contacts ORDER BY created_at DESC");
        $response['allMessages'] = $stmt->fetchAll();

        $stmt = $pdo->query("SELECT email, created_at FROM subscribers ORDER BY created_at DESC");
        $response['allSubscribers'] = $stmt->fetchAll();
    }

} catch (\PDOException $e) {
    $response['error'] = "Database Error: " . $e->getMessage();
}

echo json_encode($response);
?>