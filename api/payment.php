<?php
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);
$method = $input["method"] ?? null;

//  %90 başarı, %10 hata
$success = rand(1, 100) <= 90;

if ($success) {
    echo json_encode([
        "ok" => true,
        "message" => "Ödeme başarılı",
        "transactionId" => uniqid("pay_")
    ]);
} else {
    echo json_encode([
        "ok" => false,
        "error" => "Ödeme reddedildi. Lütfen tekrar deneyin."
    ]);
}