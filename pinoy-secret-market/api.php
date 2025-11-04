<?php
header('Content-Type: application/json');


$data = json_decode(file_get_contents('php://input'), true);


$snack = $data['snack'] ?? '';
$cash = floatval($data['cash'] ?? 0);
$quantity = intval($data['quantity'] ?? 0);


$prices = [
    'Pancit Canton Crack' => 15,
    'Bazooka' => 5,
    'Kornets' => 10
];


if (empty($snack) || $cash <= 0 || $quantity <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Please fill in all fields with valid values.'
    ]);
    exit;
}

if (!isset($prices[$snack])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid snack selected.'
    ]);
    exit;
}


$total = $prices[$snack] * $quantity;


if ($cash < $total) {
    echo json_encode([
        'success' => false,
        'message' => 'Insufficient funds. Total is ₱' . number_format($total, 2)
    ]);
    exit;
}


$change = $cash - $total;

echo json_encode([
    'success' => true,
    'message' => 'Transaction successful!',
    'change' => $change
]);
?>
