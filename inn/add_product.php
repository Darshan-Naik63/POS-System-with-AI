<?php
session_start();
include "config.php";

// Function to generate unique barcode
function generateUniqueBarcode($connection) {
    do {
        // Generate barcode: AJ + 5 random digits
        $barcode = 'AJ' . str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
        
        // Check if barcode exists
        $stmt = $connection->prepare("SELECT id FROM products WHERE barcode = ?");
        $stmt->bind_param("s", $barcode);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
    } while ($exists);
    
    return $barcode;
}

// Generate barcode for new form or after successful submission
if (!isset($_POST['barcode']) || (isset($success) && $success)) {
    $generatedBarcode = generateUniqueBarcode($connection);
} else {
    $generatedBarcode = $_POST['barcode'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['product_name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['quantity']);
    $barcode = trim($_POST['barcode']);
    
    // Validate inputs
    if (empty($name)) {
        $error = "Product name is required!";
    } elseif ($price <= 0) {
        $error = "Price must be greater than 0!";
    } elseif ($stock < 0) {
        $error = "Quantity cannot be negative!";
    } else {
        // Insert product (barcode is auto-generated and unique)
        $stmt = $connection->prepare("INSERT INTO products (name, barcode, price, stock) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $name, $barcode, $price, $stock);
        
        if ($stmt->execute()) {
            $success = "Product added successfully! Barcode: " . $barcode;
            // Generate new barcode for next product
            $generatedBarcode = generateUniqueBarcode($connection);
            // Clear form
            $_POST = array();
        } else {
            $error = "Error adding product: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #0078ff;
        }
        
        input[readonly] {
            background-color: #f0f0f0;
            cursor: not-allowed;
        }
        
        .auto-generated {
            font-size: 12px;
            color: #666;
            font-style: italic;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            background-color: #0078ff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        .btn:hover {
            background-color: #0056b3;
        }
        
        .btn-secondary {
            background-color: #666;
            margin-top: 10px;
        }
        
        .btn-secondary:hover {
            background-color: #444;
        }
        
        .message {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #0078ff;
            text-decoration: none;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
        <h2>Add New Product</h2>
        
        <?php if (isset($success)): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="product_name">Product Name *</label>
                <input type="text" id="product_name" name="product_name" 
                       value="<?php echo isset($_POST['product_name']) ? htmlspecialchars($_POST['product_name']) : ''; ?>" 
                       required autofocus>
            </div>
            
            <div class="form-group">
                <label for="barcode">Barcode (Auto-generated)</label>
                <input type="text" id="barcode" name="barcode" 
                       value="<?php echo htmlspecialchars($generatedBarcode); ?>" 
                       readonly required>
                <small class="auto-generated">✓ Automatically generated unique barcode</small>
            </div>
            
            <div class="form-group">
                <label for="price">Price (₹) *</label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" 
                       value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" 
                       placeholder="e.g., 99.99" required>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity (Stock) *</label>
                <input type="number" id="quantity" name="quantity" min="0" 
                       value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : ''; ?>" 
                       placeholder="e.g., 100" required>
            </div>
            
            <button type="submit" name="add_product" class="btn">Add Product</button>
            <button type="button" onclick="window.location.href='billing.php'" class="btn btn-secondary">Back to Billing</button>
        </form>
        
        <div class="back-link">
            <a href="products.php">View All Products</a>
        </div>
    </div>
</body>
</html>
