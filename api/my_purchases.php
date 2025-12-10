<?php
session_start();
require_once 'db_helper.php';
header('Content-Type: application/json');

// Login kontrolü
if (!isset($_SESSION['user'])) {
    echo json_encode([]);
    exit;
}

$userId = $_SESSION['user']['id'];

$db = read_db();

// Kullanıcının ödenmiş satın almalarını çek
$myPurchases = array_filter($db['purchases'], function($p) use ($userId){
    return $p['userId'] == $userId && $p['status'] === 'paid';
});

// Kurs ID listesi
$courseIds = array_map(function($p){
    return $p['courseId'];
}, $myPurchases);

// Kursları getir
$result = [];
foreach ($db['courses'] as $course) {
    if (in_array($course['id'], $courseIds)) {
        $result[] = $course;
    }
}

echo json_encode($result);