<?php
session_start();
include "config.php";

header("Content-Type: application/json");

if (!isset($_POST['action']) || $_POST['action'] !== 'generate') {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode(["success" => false, "message" => "Cart is empty"]);
    exit;
}

// Generate bill number (integer to match database INT column)
$bill_no = rand(1000, 9999);

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $pid => $item) {
    $total += $item['price'] * $item['qty'];
}

// Insert into receipts
$stmt = $connection->prepare("INSERT INTO receipts (bill_no, date_time, grand_total) VALUES (?, NOW(), ?)");
$stmt->bind_param("id", $bill_no, $total);
$stmt->execute();
$receipt_id = $stmt->insert_id;
$stmt->close();

// Insert items
$stmt2 = $connection->prepare("
    INSERT INTO receipt_items (receipt_id, product_id, item_name, qty, price)
    VALUES (?, ?, ?, ?, ?)
");

foreach ($_SESSION['cart'] as $pid => $item) {
    $stmt2->bind_param(
        "iisid",
        $receipt_id,
        $item['product_id'],   // now available
        $item['name'],
        $item['qty'],
        $item['price']
    );
    $stmt2->execute();
}


$stmt2->close();

// Clear cart
unset($_SESSION['cart']);

echo json_encode([
    "success" => true,
    "bill_no" => $bill_no
]);
