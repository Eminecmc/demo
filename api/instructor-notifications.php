<?php
session_start();
require_once 'db_helper.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error'=>'login required']);
    exit;
}

$user = $_SESSION['user'];
if ($user['role'] !== 'instructor') {
    echo json_encode(['notifications'=>[]]);
    exit;
}

$db = read_db();

// Eğitmene ait bildirimleri çek
$notifications = array_values(array_filter($db['notifications'], function($n) use ($user){
    return $n['userId'] == $user['id'];
}));

// Okunmamışları say
$unread = array_values(array_filter($notifications, function($n){
    return empty($n['read']);
}));

echo json_encode([
    'ok' => true,
    'notifications' => $notifications,
    'unreadCount' => count($unread)
]);