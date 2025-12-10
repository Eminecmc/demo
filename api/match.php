<?php
session_start();
require_once 'db_helper.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user'])){
    http_response_code(401);
    echo json_encode(['error'=>'login required']);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);
$topic = strtolower($body['topic'] ?? 'genel');

$db = read_db();

/* TOPİC → COURSE ID eşlemesi === */
$topicToCourseId = [
    "php" => 1,
    "javascript" => 2,
    "js" => 2,
    "react" => 3,
    "reactjs" => 3
];

/* Varsayılan courseId (hiç eşleşme yoksa) */
$courseId = $topicToCourseId[$topic] ?? null;

/* Tüm eğitmenleri getir === */
$instructors = array_filter($db['users'], function($u){
    return $u['role'] === 'instructor';
});
$instructors = array_values($instructors);

/* Eğitmenleri kursId’ye göre filtrele === */
$eligible = [];

if($courseId){
    foreach($instructors as $ins){
        if(in_array($courseId, $ins['courses'])){
            $eligible[] = $ins;
        }
    }
}

/*) Eğer kursa özel eğitmen yoksa fallback olarak tüm eğitmenler kullanılabilir  */
if(count($eligible) === 0){
    $eligible = $instructors;
}

/* Seçim: ilk eğitmen */
$assigned = $eligible[0];

/*  Request kaydet */
$request = [
    'id' => time() + rand(1,999),
    'userId' => $_SESSION['user']['id'],
    'topic' => $topic,
    'status' => 'assigned',
    'assignedInstructorId' => $assigned['id'],
    'createdAt' => date('c')
];

$db['live_requests'][] = $request;

/* Eğitmene bildirim gönder */
$db['notifications'][] = [
    'id' => time() + rand(1000,9999),
    'userId' => $assigned['id'],
    'message' => "Yeni canlı ders talebi: " . $topic,
    'createdAt' => date('c')
];

write_db($db);

echo json_encode([
    'ok'=>true,
    'request'=>$request,
    'notified'=>$assigned['username']
]);