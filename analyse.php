<?php
session_start();
include "config.php";

/*
  Analyse page:
  - Assumes you have a `products` table with at least: id, name, price, (optional) stock
  - Assumes a `sales` table that logs sold items with: id, product_id, qty, total_price, sale_date
    (If your schema differs adapt the field/table names in the queries below.)
*/

$from = isset($_GET['from']) ? $_GET['from'] : '';
$to   = isset($_GET['to'])   ? $_GET['to']   : '';

// build date filter for sales subquery
$dateFilter = '';
if ($from) {
    $fromEsc = $connection->real_escape_string($from);
    $dateFilter .= " AND sale_date >= '$fromEsc'";
}
if ($to) {
    $toEsc = $connection->real_escape_string($to);
    $dateFilter .= " AND sale_date <= '$toEsc'";
}

// main query: product info + aggregated sales (sold qty and revenue)
$sql = "
SELECT
  p.id,
  p.name,
  p.price,
  COALESCE(p.stock, 0) AS stock,
  COALESCE(s.sold_qty, 0) AS sold_qty,
  COALESCE(s.revenue, 0) AS revenue
FROM products p
LEFT JOIN (
  SELECT product_id, SUM(qty) AS sold_qty, SUM(total_price) AS revenue
  FROM sales
  WHERE 1 $dateFilter
  GROUP BY product_id
) s ON p.id = s.product_id
ORDER BY p.name
";

$result = $connection->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Analysis</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 16px; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        .filters { margin-bottom: 10px; }
        input[type="date"] { padding:6px; }
        .btn { padding:6px 10px; margin-left:6px; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <h2>Sales Analysis</h2>

    <form method="get" class="filters">
        <label>From: <input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>"></label>
        <label>To: <input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>"></label>
        <button type="submit" class="btn">Filter</button>
        <a href="analyse.php" class="btn">Clear</a>
    </form>

    <table>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Sold Qty</th>
            <th>Sold Amount (Revenue)</th>
            <th>Stock</th>
            <th>Remaining</th>
        </tr>

<?php
$grandSoldQty = 0;
$grandRevenue = 0.0;
$grandRemaining = 0;

if ($result && $result->num_rows) {
    while ($row = $result->fetch_assoc()) {
        $name = $row['name'];
        $price = (float)$row['price'];
        $soldQty = (int)$row['sold_qty'];
        $revenue = (float)$row['revenue'];
        $stock = is_null($row['stock']) ? null : (int)$row['stock'];

        // remaining = stock - soldQty if stock provided; otherwise show 'N/A'
        $remaining = is_null($stock) ? null : ($stock - $soldQty);

        $grandSoldQty += $soldQty;
        $grandRevenue += $revenue;
        if (!is_null($remaining)) $grandRemaining += max(0, $remaining);

        echo "<tr>";
        echo "<td>" . htmlspecialchars($name) . "</td>";
        echo "<td>₹" . number_format($price,2) . "</td>";
        echo "<td>" . number_format($soldQty) . "</td>";
        echo "<td>₹" . number_format($revenue,2) . "</td>";
        echo "<td>" . (is_null($stock) ? 'N/A' : number_format($stock)) . "</td>";
        echo "<td>" . (is_null($remaining) ? 'N/A' : number_format($remaining)) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6' style='text-align:center'>No products found.</td></tr>";
}
?>

        <tr style="font-weight:bold; background:#fafafa;">
            <td>Totals</td>
            <td></td>
            <td><?php echo number_format($grandSoldQty); ?></td>
            <td>₹<?php echo number_format($grandRevenue,2); ?></td>
            <td></td>
            <td><?php echo number_format($grandRemaining); ?></td>
        </tr>
    </table>

    <p style="margin-top:12px; color:#666">
      Notes:
      <ul>
        <li>Adapt table/column names if your schema is different (products.stock, sales.qty, sales.total_price, sales.sale_date).</li>
        <li>If you don't have a sales table, you need to store completed invoices/sales into one when payment completes so analysis works.</li>
      </ul>
    </p>
</body>
</html>
```// filepath: c:\xampp\htdocs\anj\inn\analyse.php
<?php
include "config.php";

/*
  Analyse page:
  - Assumes you have a `products` table with at least: id, name, price, (optional) stock
  - Assumes a `sales` table that logs sold items with: id, product_id, qty, total_price, sale_date
    (If your schema differs adapt the field/table names in the queries below.)
*/

$from = isset($_GET['from']) ? $_GET['from'] : '';
$to   = isset($_GET['to'])   ? $_GET['to']   : '';

// build date filter for sales subquery
$dateFilter = '';
if ($from) {
    $fromEsc = $connection->real_escape_string($from);
    $dateFilter .= " AND sale_date >= '$fromEsc'";
}
if ($to) {
    $toEsc = $connection->real_escape_string($to);
    $dateFilter .= " AND sale_date <= '$toEsc'";
}

// main query: product info + aggregated sales (sold qty and revenue)
$sql = "
SELECT
  p.id,
  p.name,
  p.price,
  COALESCE(p.stock, 0) AS stock,
  COALESCE(s.sold_qty, 0) AS sold_qty,
  COALESCE(s.revenue, 0) AS revenue
FROM products p
LEFT JOIN (
  SELECT product_id, SUM(qty) AS sold_qty, SUM(total_price) AS revenue
  FROM sales
  WHERE 1 $dateFilter
  GROUP BY product_id
) s ON p.id = s.product_id
ORDER BY p.name
";

$result = $connection->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Analysis</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 16px; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        .filters { margin-bottom: 10px; }
        input[type="date"] { padding:6px; }
        .btn { padding:6px 10px; margin-left:6px; }
    </style>
</head>
<body>
    <h2>Sales Analysis</h2>

    <form method="get" class="filters">
        <label>From: <input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>"></label>
        <label>To: <input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>"></label>
        <button type="submit" class="btn">Filter</button>
        <a href="analyse.php" class="btn">Clear</a>
    </form>

    <table>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Sold Qty</th>
            <th>Sold Amount (Revenue)</th>
            <th>Stock</th>
            <th>Remaining</th>
        </tr>

<?php
$grandSoldQty = 0;
$grandRevenue = 0.0;
$grandRemaining = 0;

if ($result && $result->num_rows) {
    while ($row = $result->fetch_assoc()) {
        $name = $row['name'];
        $price = (float)$row['price'];
        $soldQty = (int)$row['sold_qty'];
        $revenue = (float)$row['revenue'];
        $stock = is_null($row['stock']) ? null : (int)$row['stock'];

        // remaining = stock - soldQty if stock provided; otherwise show 'N/A'
        $remaining = is_null($stock) ? null : ($stock - $soldQty);

        $grandSoldQty += $soldQty;
        $grandRevenue += $revenue;
        if (!is_null($remaining)) $grandRemaining += max(0, $remaining);

        echo "<tr>";
        echo "<td>" . htmlspecialchars($name) . "</td>";
        echo "<td>₹" . number_format($price,2) . "</td>";
        echo "<td>" . number_format($soldQty) . "</td>";
        echo "<td>₹" . number_format($revenue,2) . "</td>";
        echo "<td>" . (is_null($stock) ? 'N/A' : number_format($stock)) . "</td>";
        echo "<td>" . (is_null($remaining) ? 'N/A' : number_format($remaining)) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6' style='text-align:center'>No products found.</td></tr>";
}
?>

        <tr style="font-weight:bold; background:#fafafa;">
            <td>Totals</td>
            <td></td>
            <td><?php echo number_format($grandSoldQty); ?></td>
            <td>₹<?php echo number_format($grandRevenue,2); ?></td>
            <td></td>
            <td><?php echo number_format($grandRemaining); ?></td>
        </tr>
    </table>

    <p style="margin-top:12px; color:#666">
      Notes:
      <ul>
        <li>Adapt table/column names if your schema is different (products.stock, sales.qty, sales.total_price, sales.sale_date).</li>
        <li>If you don't have a sales table, you need to store completed invoices/sales into one when payment completes so analysis works.</li>
      </ul>
    </p>
</body>
</html>