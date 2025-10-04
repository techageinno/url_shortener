<?php
require 'config.php';

// Handle AJAX shorten request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'shorten_url') {
    header('Content-Type: application/json');

    if (!isset($_POST['original_url']) || empty($_POST['original_url'])) {
        echo json_encode(['success' => false, 'message' => 'Original URL is required']);
        exit;
    }

    $original_url = trim($_POST['original_url']);

    if (!filter_var($original_url, FILTER_VALIDATE_URL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid URL format']);
        exit;
    }

    $max_attempts = 10;
    $short_code = '';
    $unique = false;

    for ($i = 0; $i < $max_attempts; $i++) {
        $short_code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, 6);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM urls WHERE short_code = ?");
        $stmt->execute([$short_code]);
        if ($stmt->fetchColumn() == 0) {
            $unique = true;
            break;
        }
    }

    if (!$unique) {
        echo json_encode(['success' => false, 'message' => 'Unable to generate unique short code. Try again.']);
        exit;
    }

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    try {
        $stmt = $pdo->prepare("INSERT INTO urls (original_url, short_code, ip_address) VALUES (?, ?, ?)");
        $stmt->execute([$original_url, $short_code, $ip_address]);

        $stmt = $pdo->prepare("SELECT * FROM urls WHERE short_code = ?");
        $stmt->execute([$short_code]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data' => [
                'short_code' => $record['short_code'],
                'original_url' => $record['original_url'],
                'clicks' => $record['clicks'],
                'created_at' => $record['created_at']
            ]
        ]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred.']);
    }
    exit;
}

// Handle redirection if short code is provided
if (isset($_GET['code']) && !empty($_GET['code'])) {
    $short_code = $_GET['code'];
    $stmt = $pdo->prepare("SELECT * FROM urls WHERE short_code = ?");
    $stmt->execute([$short_code]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($record) {
        $stmt = $pdo->prepare("UPDATE urls SET clicks = clicks + 1 WHERE id = ?");
        $stmt->execute([$record['id']]);
        header("Location: " . $record['original_url']);
        exit;
    } else {
        echo "Short code not found.";
    }
}
