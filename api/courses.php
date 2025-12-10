<?php
require_once 'db_helper.php';
header('Content-Type: application/json');
$db = read_db();
echo json_encode($db['courses']);
