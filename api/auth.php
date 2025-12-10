<?php
session_start();
require_once 'db_helper.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
  case 'POST':
      $body = json_decode(file_get_contents('php://input'), true);

      $email = trim($body['email'] ?? '');
      $password = trim($body['password'] ?? '');

      if ($email === '' || $password === '') {
          http_response_code(400);
          echo json_encode(['ok'=>false, 'error'=>'Email ve şifre gerekli']);
          exit;
      }

      // email ile kullanıcı bul
      $user = find_user_by_email($email);

      if ($user && $user['password'] === $password) {

          // Session’a user verisi yaz
          $_SESSION['user'] = [
              'id'       => $user['id'],
              'username' => $user['username'],
              'email'    => $user['email'],
              'role'     => $user['role']
          ];

          echo json_encode(['ok'=>true, 'user'=>$_SESSION['user']]);
      } else {
          http_response_code(401);
          echo json_encode(['ok'=>false, 'error'=>'Email veya şifre hatalı']);
      }
      break;
  case 'GET':
      echo json_encode([
          'ok'   => true,
          'user' => $_SESSION['user'] ?? null
      ]);
      break;

  /* 
        LOGOUT (DELETE)
 */
  case 'DELETE':
      session_destroy();
      echo json_encode(['ok'=>true]);
      break;

  default:
      http_response_code(405);
      echo json_encode(['error'=>'Method not allowed']);
      break;
}
