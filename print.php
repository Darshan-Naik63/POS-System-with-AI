<?php
session_start();
include "config.php";

// Validate bill_no
if (!isset($_GET['bill_no']) || empty($_GET['bill_no'])) {
    echo "Missing bill number";
    exit;
}

$bill_no = $_GET['bill_no'];

// Fetch bill main info
$stmt = $connection->prepare("SELECT * FROM receipts WHERE bill_no = ?");
$stmt->bind_param("i", $bill_no);
$stmt->execute();
$result = $stmt->get_result();
$bill = $result->fetch_assoc();
$stmt->close();

if (!$bill) {
    echo "Bill not found";
    exit;
}

$receipt_id = $bill['id'];

// Fetch bill items into an array
$stmt2 = $connection->prepare("SELECT * FROM receipt_items WHERE receipt_id = ?");
$stmt2->bind_param("i", $receipt_id);
$stmt2->execute();
$result2 = $stmt2->get_result();
$items = $result2->fetch_all(MYSQLI_ASSOC); // Fetch all items into array
$stmt2->close();

// Calculate totals
$subtotal = 0;
foreach ($items as $it) {
    $subtotal += $it['qty'] * $it['price'];
}
$tax = $subtotal * 0.03; // 3% GST
$grand_total = $subtotal + $tax;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice - <?php echo $bill_no; ?></title>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, sans-serif;
        background: #f5f5f5;
        padding: 20px;
    }
    p{
        font-size:20px;
    }
    .invoice-box {
        max-width: 800px;
        margin: auto;
        background: white;
        padding: 25px;
        border: 1px solid #eee;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.15);
        font-size: 14px;
        line-height: 20px;
        color: #555;
    }

    .header {
        text-align: center;
        margin-bottom: 20px;
    }

    .header h2 {
        margin: 0;
        font-size: 28px;
        color: #333;
    }

    .details table {
        width: 100%;
        margin-bottom: 20px;
    }

    .details td {
        padding: 4px 0;
    }

    .items table {
        width: 100%;
        border-collapse: collapse;
    }

    .items th {
        background: #0078ff;
        color: white;
        padding: 10px;
        text-align: left;
        font-size: 14px;
    }

    .items td {
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    .totals {
        margin-top: 20px;
        float: right;
        width: 300px;
    }

    .totals table {
        width: 100%;
    }

    .totals td {
        padding: 5px 0;
        font-size: 15px;
    }

    .totals .grand {
        font-size: 18px;
        font-weight: bold;
        border-top: 2px solid black;
        padding-top: 8px;
    }

    .footer {
        margin-top: 40px;
        text-align: center;
        font-size: 12px;
        color: #777;
    }

    @media print {
        body { background: white; }
        .invoice-box { box-shadow: none; }
        .no-print { display: none; }
    }
</style>

</head>
<body>
    <?php include 'menu.php'; ?>

<div class="invoice-box">

    <div class="header">
        <h2>INVOICE</h2>
        <p>Anjanaadri Enterprises</p>
    </div>

    <!-- BILL DETAILS -->
    <div class="details">
        <table>
            <tr>
                <td><strong>Bill No:</strong> <?php echo $bill_no; ?></td>
                <td style="text-align:right;"><strong>Date:</strong> <?php echo $bill['date_time']; ?></td>
            </tr>
            <tr>
                <td><strong>Customer:</strong> Walk-in</td>
                <td style="text-align:right;"><strong>Phone:</strong>1234567890</td>
            </tr>
        </table>
    </div>

    <!-- ITEMS TABLE -->
    <div class="items">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Rate</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                <?php
$i = 1;
foreach ($items as $item) {
    $total = $item['qty'] * $item['price'];
    echo "
        <tr>
            <td>{$i}</td>
            <td>{$item['item_name']}</td>
            <td>{$item['qty']}</td>
            <td>{$item['price']}</td>
            <td>{$total}</td>
        </tr>
    ";
    $i++;
}
?>



            </tbody>
        </table>
    </div>

    <!-- TOTALS -->
    <div class="totals">
        <table>
            <tr>
                <td><strong>Subtotal:</strong></td>
                <td style="text-align:right;"><?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <tr>
                <td><strong>GST (3%):</strong></td>
                <td style="text-align:right;"><?php echo number_format($tax, 2); ?></td>
            </tr>
            <tr class="grand">
                <td>Grand Total:</td>
                <td style="text-align:right;">₹ <?php echo number_format($grand_total, 2); ?></td>
            </tr>
        </table>
    </div>

    <div style="clear: both;"></div>

    <!-- FOOTER -->
    <div class="footer">
        © <?php echo date("Y"); ?> Your Shop Name — Thank You for Shopping!
    </div>

</div>

<!-- Print Button -->
<div class="no-print" style="text-align: center; margin-top: 20px; padding: 20px;">
    <button onclick="window.print()" style="padding: 12px 30px; font-size: 16px; background-color: #0078ff; color: white; border: none; border-radius: 5px; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
        🖨️ Print Invoice
    </button>
    <button onclick="window.close()" style="padding: 12px 30px; font-size: 16px; background-color: #666; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
        ✖ Close
    </button>
</div>

<script>
// Auto-print is disabled - user can click the Print button when ready
</script>

</body>
</html>
