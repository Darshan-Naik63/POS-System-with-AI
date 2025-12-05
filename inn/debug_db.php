<?php
include "config.php";

echo "<h2>Database Debug Information</h2>";

// Check receipts table
echo "<h3>Receipts Table:</h3>";
$result = $connection->query("SELECT * FROM receipts ORDER BY id DESC LIMIT 5");
if ($result) {
    echo "<table border='1'><tr><th>ID</th><th>Bill No</th><th>Date Time</th><th>Grand Total</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['bill_no']}</td><td>{$row['date_time']}</td><td>{$row['grand_total']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $connection->error;
}

echo "<br><br>";

// Check receipt_items table
echo "<h3>Receipt Items Table:</h3>";
$result2 = $connection->query("SELECT * FROM receipt_items ORDER BY id DESC LIMIT 10");
if ($result2) {
    echo "<table border='1'><tr><th>ID</th><th>Receipt ID</th><th>Product ID</th><th>Item Name</th><th>Qty</th><th>Price</th></tr>";
    while ($row = $result2->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['receipt_id']}</td><td>{$row['product_id']}</td><td>{$row['item_name']}</td><td>{$row['qty']}</td><td>{$row['price']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $connection->error;
}

echo "<br><br>";

// Show table structures
echo "<h3>Receipts Table Structure:</h3>";
$result3 = $connection->query("DESCRIBE receipts");
if ($result3) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $result3->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
    }
    echo "</table>";
}

echo "<br><br>";

echo "<h3>Receipt Items Table Structure:</h3>";
$result4 = $connection->query("DESCRIBE receipt_items");
if ($result4) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $result4->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
    }
    echo "</table>";
}
?>
