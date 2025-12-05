<?php
session_start();
include "config.php";

// NO JSON HEADER HERE!

// Handle reset cart early
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset') {
    $_SESSION['cart'] = [];
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
 
<!DOCTYPE html>
<html>
<head>                                      
<title>Billing with Barcode</title>
<style>
    body { font-family: Arial; background: #f5f5f5;
            padding: 20px; }
    input, button { padding: 8px; margin: 5px; }
    table { border-collapse: collapse; width: 100%; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    .qty-controls { display: flex; gap: 5px; align-items: center; }
    .qty-btn { padding: 4px 8px; cursor: pointer; }
    .delete-btn { padding: 4px 8px; background-color: #ff4444; color: white; cursor: pointer; border: none; border-radius: 3px; }
    .no-underline { text-decoration: none; display: inline-block; }
    h2{ text-align: center; font-size: 40px; }
    .container{ width: 80%; border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: auto; padding:50px;
        background: white;}


</style>

<script>
function focusInput(){
    document.getElementById('barcode').focus();
}
</script>
</head>

<body onload="focusInput()">
    <div class="container">
    <?php include 'menu.php'; ?>

    <h2>-Billing System </h2>

<form action="" method="post">
    <label >Scan Barcode:</label>
    <input type="text" name="barcode" id="barcode" autofocus>
</form>

<?php
// Handle quantity increase/decrease and remove
if (isset($_POST['action']) && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    
    // Initialize cart if not set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Check if product exists in cart before modifying
    if ($_POST['action'] === 'increase' && isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['qty']++;
    } elseif ($_POST['action'] === 'decrease' && isset($_SESSION['cart'][$product_id]) && $_SESSION['cart'][$product_id]['qty'] > 1) {
        $_SESSION['cart'][$product_id]['qty']--;
    } elseif ($_POST['action'] === 'remove' && isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    
    // Redirect to prevent form resubmission on refresh
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// If product scanned
if (isset($_POST['barcode'])) {
    $barcode = $_POST['barcode'];
    $product = $connection->query("SELECT * FROM products WHERE barcode='$barcode'")->fetch_assoc();
    if ($product) {

        // Add to cart
        $id = $product['id'];
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = [
    'product_id' => $id,
    'name'       => $product['name'],
    'price'      => $product['price'],
    'qty'        => 1
];

        } else {
            $_SESSION['cart'][$id]['qty']++;
        }
        
        // Redirect to prevent form resubmission on refresh
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } else {
        // Store error in session and redirect
        $_SESSION['error_message'] = 'Product not found!';
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>

<?php
// Display error message if exists
if (isset($_SESSION['error_message'])) {
    echo "<p style='color:red; font-weight:bold;'>{$_SESSION['error_message']}</p>";
    unset($_SESSION['error_message']);
}
?>

<h3>Cart Items</h3>
<table>
<tr>
    <th>Item</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $item) {
        $unitPrice = (float)$item['price'];
        $qty = (int)$item['qty'];

        $lineTotal = $unitPrice * $qty;
        $total += $lineTotal;

        // format values
        $fmtUnitPrice = number_format($unitPrice, 2);
        $fmtLineTotal = number_format($lineTotal, 2);

        echo "<tr>
                <td>{$item['name']}</td>
                <td>
                    <div class='qty-controls'>
                        <form method='post' style='display:inline'>
                            <input type='hidden' name='product_id' value='$id'>
                            <input type='hidden' name='action' value='decrease'>
                            <button type='submit' class='qty-btn'>−</button>
                        </form>
                        <span>{$qty}</span>
                        <form method='post' style='display:inline'>
                            <input type='hidden' name='product_id' value='$id'>
                            <input type='hidden' name='action' value='increase'>
                            <button type='submit' class='qty-btn'>+</button>
                        </form>
                    </div>
                </td>
                <td>₹{$fmtUnitPrice}</td>
                <td><strong>₹{$fmtLineTotal}</strong></td>
                <td>
                    <form method='post' style='display:inline'>
                        <input type='hidden' name='product_id' value='$id'>
                        <input type='hidden' name='action' value='remove'>
                        <button type='submit' class='delete-btn'>Delete</button>
                    </form>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5' style='text-align:center'>Cart is empty</td></tr>";
}
?>

<tr>
    <td colspan="3"><strong>Grand Total</strong></td>
    <td colspan="2"><strong>₹<?php echo number_format($total, 2); ?></strong></td>
</tr>
</table>

<input type="hidden" id="grandTotalValue" value="<?php echo $total; ?>">

<br>

<a href="#" id="printBtn" class="no-underline">
    <button type="button">Print Invoice</button>
</a>
<form method='post' style='display:inline'>
    <input type='hidden' name='action' value='reset'>
    <button type='submit' style='background-color: #ff9800; color: white; padding: 8px; margin: 5px; border: none; border-radius: 3px; cursor: pointer;'>Reset Cart</button>
</form>

<script>
(function(){
    const grandTotal = parseFloat(document.getElementById('grandTotalValue')?.value || 0);
    const printBtn = document.getElementById('printBtn');
    if (!printBtn) return;

    printBtn.addEventListener('click', function(e){
        e.preventDefault();

        if (grandTotal === 0) {
            alert('Cart is empty!');
            return;
        }

        // Open popup first to avoid popup blockers
        const popup = window.open('about:blank', '_blank');
        if (!popup) {
            alert('Popup blocked. Allow popups for this site and try again.');
            return;
        }

        fetch('generate_bill.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=generate'
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.success && data.bill_no) {
                // navigate popup to the print page
                popup.location = 'print.php?bill_no=' + encodeURIComponent(data.bill_no);

                // clear server-side cart and reload parent after small delay
                setTimeout(() => {
                    fetch(window.location.href, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'action=reset'
                    }).finally(() => {
                        try { window.location.reload(); } catch (err) {}
                    });
                }, 1000);
            } else {
                try { popup.close(); } catch (e) {}
                alert(data?.message || 'Error generating bill');
            }
        })
        .catch(err => {
            try { popup.close(); } catch (e) {}
            console.error('generate_bill error:', err);
            alert('Server or network error. Check browser console (Network) for generate_bill.php response.');
        });
    });
})();
</script>

<script>
document.getElementById("generateBillBtn").addEventListener("click", function () {
    fetch("generate_bill.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "action=generate"
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Open print window
            window.open("print.php?bill_no=" + data.bill_no, "_blank");

            // Clear cart on screen
            location.reload();
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Failed to generate bill");
    });
});
(function () {
    const printBtn = document.getElementById("printBtn");
    if (!printBtn) return;

    printBtn.addEventListener("click", function (e) {
        e.preventDefault();

        // Prevent printing if cart empty
        const total = parseFloat(document.getElementById("grandTotalValue").value || 0);
        if (total === 0) {
            alert("Cart is empty!");
            return;
        }

        // Open popup early (required for popup blockers)
        const popup = window.open("about:blank", "_blank");

        fetch("generate_bill.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "action=generate",
        })
            .then((res) => res.json())
            .then((data) => {
                if (data.success) {
                    // Load print page correctly
                    popup.location = "print.php?bill_no=" + data.bill_no;

                    // Reset cart AFTER print opens
                    setTimeout(() => {
                        fetch("", {
                            method: "POST",
                            headers: { "Content-Type": "application/x-www-form-urlencoded" },
                            body: "action=reset",
                        }).then(() => location.reload());
                    }, 800);
                } else {
                    popup.close();
                    alert(data.message || "Error generating bill");
                }
            })
            .catch((err) => {
                popup.close();
                console.error(err);
                alert("Error connecting to server");
            });
    });
})();
O
</script>
</div>


</body>
</html>
