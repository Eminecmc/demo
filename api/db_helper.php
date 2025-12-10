<?php
// Basit JSON db
define('DB_FILE', __DIR__ . '/../data/db.json');

function read_db(){
  $json = file_get_contents(DB_FILE);
  return json_decode($json, true);
}

function write_db($data){
  file_put_contents(DB_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/*emaile göre kullanıcı arama */
function find_user_by_email($email){
  $db = read_db();
  foreach($db['users'] as $u) if($u['email'] === $email) return $u;
  return null;
}
