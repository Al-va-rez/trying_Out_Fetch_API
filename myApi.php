<?php
$request = json_decode(file_get_contents("php://input"), true);

if (!$request) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request."]);
    exit;
}

$snackName = $request['snackName'] ?? null;
$price = $request['price'] ?? 0;
$cash = $request['cash'] ?? null;
$quantity = $request['quantity'] ?? null;

if (empty($cash) || empty($quantity)) {
    http_response_code(400);
    echo json_encode(["error" => "Both fields are required."]);
    exit;
}

$total = $price * $quantity;

if ($cash < $total) {
    http_response_code(400);
    echo json_encode(["error" => "Insufficient cash."]);
    exit;
}

$change = $cash - $total;

header("Content-Type: application/json");
echo json_encode([
    "message" => "Transaction successful.",
    "snack" => $snackName,
    "total" => $total,
    "change" => $change
]);
?>