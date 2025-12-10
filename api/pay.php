<?php
session_start();
require_once 'db_helper.php';
header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

if($method === 'GET'){
  $purchaseId = $_GET['purchaseId'] ?? null;
  echo json_encode(['message'=>'simüle ödeme sayfası', 'purchaseId'=>$purchaseId]);
  exit;
}

if($method === 'POST'){
  $body = json_decode(file_get_contents('php://input'), true);
  $purchaseId = $body['purchaseId'] ?? null;
  $success = $body['success'] ?? true; 
  $db = read_db();
  foreach($db['purchases'] as &$p){
    if($p['id'] == $purchaseId){
      $p['status'] = $success ? 'paid' : 'failed';
      // Başarılı olursa, kullanıcının satın aldıkları listesine ekle
      if($success){
        foreach($db['users'] as &$u) if($u['id']==$p['userId']){
          if(!isset($u['purchased'])) $u['purchased'] = [];
          $u['purchased'][] = $p['courseId'];
        }
      }
      write_db($db);
      echo json_encode(['ok'=>true, 'purchase'=>$p]);
      exit;
    }
  }
  http_response_code(404); echo json_encode(['error'=>'purchase not found']);
}
