<?php
session_start();
require_once 'db_helper.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user'])){ http_response_code(401); echo json_encode(['error'=>'login required']); exit; }
$body = json_decode(file_get_contents('php://input'), true);
$courseId = $body['courseId'] ?? null;
if(!$courseId){ http_response_code(400); echo json_encode(['error'=>'courseId required']); exit; }

$db = read_db();
$course = null; foreach($db['courses'] as $c) if($c['id']==$courseId) $course = $c;
if(!$course){ http_response_code(404); echo json_encode(['error'=>'course not found']); exit; }


$purchase = [
  'id' => time() + rand(1,999),
  'userId' => $_SESSION['user']['id'],
  'courseId' => $courseId,
  'amount' => $course['price'],
  'status' => 'pending'
];
$db['purchases'][] = $purchase;
write_db($db);


echo json_encode(['ok'=>true, 'purchase'=>$purchase, 'paymentUrl'=>'/api/pay.php?purchaseId='.$purchase['id']]);
