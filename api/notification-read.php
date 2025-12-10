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
$body = json_decode(file_get_contents('php://input'), true);
$id = $body['id'] ?? null;

if (!$id) {
    echo json_encode(['ok'=>false, 'error'=>'id required']);
    exit;
}

$db = read_db();

foreach ($db['notifications'] as &$n) {
    if ($n['id'] == $id && $n['userId'] == $user['id']) {
        $n['read'] = true;
    }
}

write_db($db);

echo json_encode(['ok'=>true]);