<?php
include "config.php";
session_start();

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    if ($_POST['action'] === 'search_product') {
        $query = trim($_POST['query'] ?? '');
        
        if (strlen($query) < 1) {
            echo json_encode(['success' => false, 'message' => 'Please enter a search term']);
            exit;
        }

        // Search by name or barcode
        $stmt = $connection->prepare("SELECT id, name, price, barcode FROM products WHERE name LIKE ? OR barcode LIKE ? LIMIT 20");
        $searchTerm = "%" . $query . "%";
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        echo json_encode(['success' => true, 'products' => $products]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Barcode Generator</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
    .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #333; }
    
    /* Search Section */
    .search-box { display: flex; gap: 10px; margin-bottom: 20px; }
    .search-box input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
    .search-btn { padding: 10px 20px; background: #0078ff; color: white; border: none; border-radius: 4px; cursor: pointer; }
    .search-btn:hover { background: #0056b3; }

    /* Results Table */
    .results-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; display: none; }
    .results-table th, .results-table td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    .results-table th { background: #f8f9fa; }
    .results-table tr:hover { background: #f1f1f1; }
    .select-radio { transform: scale(1.5); cursor: pointer; }

    /* Controls */
    .controls { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; display: none; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input { padding: 8px; width: 100px; }
    
    .generate-btn { padding: 12px 24px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
    .generate-btn:hover { background: #218838; }

    /* Display Section */
    .barcode-display { margin-top: 30px; text-align: center; padding: 20px; border: 2px solid #ddd; border-radius: 4px; background: #fafafa; display: none; }
    .barcode-display.show { display: block; }
    .barcode-img { max-width: 100%; height: auto; margin: 15px 0; }
    
    .print-btn { padding: 10px 20px; background: #333; color: white; border: none; border-radius: 4px; cursor: pointer; margin-top: 15px; font-size: 16px; }
    .print-btn:hover { background: #555; }
</style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Product Barcode Generator</h2>

    <!-- Search Section -->
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Enter Product Name or Barcode..." onkeypress="handleEnter(event)">
        <button class="search-btn" onclick="searchProduct()">Search</button>
    </div>

    <div id="searchMsg"></div>

    <!-- Results Table -->
    <table id="resultsTable" class="results-table">
        <thead>
            <tr>
                <th width="50">Select</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Barcode</th>
            </tr>
        </thead>
        <tbody id="resultsBody"></tbody>
    </table>

    <!-- Generation Controls -->
    <div id="controls" class="controls">
        <div class="form-group">
            <label>Quantity (Labels to print):</label>
            <input type="number" id="labelQty" value="1" readonly style="background-color: #e9ecef; cursor: not-allowed;">
        </div>
        <button class="generate-btn" onclick="generateBarcode()">Generate Barcode</button>
    </div>

    <!-- Display Section -->
    <div id="barcodeDisplay" class="barcode-display">
        <h3>Generated Label</h3>
        
        <div id="labelPreview">
            <div style="font-size: 18px; font-weight: bold; margin-bottom: 5px;" id="previewName"></div>
            <div style="font-size: 16px; margin-bottom: 5px;">Price: ₹<span id="previewPrice"></span></div>
            <img id="barcodeImage" class="barcode-img" alt="Barcode"/>
            <div style="font-size: 14px;" id="previewBarcode"></div>
        </div>

        <button class="print-btn" onclick="printBarcode()">🖨️ Print Barcode</button>
    </div>
</div>

<script>
let selectedProduct = null;

function handleEnter(e) {
    if (e.key === 'Enter') searchProduct();
}

function searchProduct() {
    const query = document.getElementById('searchInput').value.trim();
    if (!query) return;

    // Reset UI
    document.getElementById('resultsTable').style.display = 'none';
    document.getElementById('controls').style.display = 'none';
    document.getElementById('barcodeDisplay').classList.remove('show');
    document.getElementById('searchMsg').innerHTML = 'Searching...';

    const formData = new FormData();
    formData.append('action', 'search_product');
    formData.append('query', query);

    fetch('barcode.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const tbody = document.getElementById('resultsBody');
            tbody.innerHTML = '';
            
            if (data.products.length === 0) {
                document.getElementById('searchMsg').innerHTML = '<span style="color:red">No products found</span>';
                return;
            }

            document.getElementById('searchMsg').innerHTML = '';
            data.products.forEach(p => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="text-align:center">
                        <input type="radio" name="product_select" class="select-radio" 
                               onchange='selectProduct(${JSON.stringify(p)})'>
                    </td>
                    <td>${p.name}</td>
                    <td>₹${parseFloat(p.price).toFixed(2)}</td>
                    <td>${p.barcode}</td>
                `;
                tbody.appendChild(tr);
            });
            
            document.getElementById('resultsTable').style.display = 'table';
        } else {
            document.getElementById('searchMsg').innerHTML = `<span style="color:red">${data.message}</span>`;
        }
    })
    .catch(err => {
        console.error(err);
        document.getElementById('searchMsg').innerHTML = '<span style="color:red">Error searching products</span>';
    });
}

function selectProduct(product) {
    selectedProduct = product;
    document.getElementById('controls').style.display = 'block';
    // Reset quantity to 1 as requested
    document.getElementById('labelQty').value = 1;
    // Hide previous generation
    document.getElementById('barcodeDisplay').classList.remove('show');
}

function generateBarcode() {
    if (!selectedProduct) return;

    // Update Preview
    document.getElementById('previewName').textContent = selectedProduct.name;
    document.getElementById('previewPrice').textContent = parseFloat(selectedProduct.price).toFixed(2);
    document.getElementById('previewBarcode').textContent = selectedProduct.barcode;
    
    // Generate Image URL
    const barcodeUrl = `https://barcode.tec-it.com/barcode.ashx?data=${encodeURIComponent(selectedProduct.barcode)}&code=Code128&translate-esc=on`;
    document.getElementById('barcodeImage').src = barcodeUrl;

    document.getElementById('barcodeDisplay').classList.add('show');
}

function printBarcode() {
    if (!selectedProduct) return;
    
    const qty = document.getElementById('labelQty').value;
    const barcodeUrl = document.getElementById('barcodeImage').src;
    
    const printWindow = window.open('', '_blank');
    
    let labelsHtml = '';
    for(let i=0; i<qty; i++) {
        labelsHtml += `
            <div class="label">
                <div class="p-name">${selectedProduct.name}</div>
                <div class="p-price">Price: ₹${parseFloat(selectedProduct.price).toFixed(2)}</div>
                <img src="${barcodeUrl}" alt="Barcode">
                <div class="p-code">${selectedProduct.barcode}</div>
            </div>
        `;
    }

    printWindow.document.write(`
        <html>
        <head>
            <title>Print Labels</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                .label { 
                    border: 1px dashed #ccc; 
                    padding: 10px; 
                    margin: 10px; 
                    display: inline-block; 
                    text-align: center;
                    width: 200px;
                    page-break-inside: avoid;
                }
                .p-name { font-weight: bold; font-size: 14px; margin-bottom: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
                .p-price { font-size: 12px; margin-bottom: 5px; }
                img { max-width: 100%; height: 50px; }
                .p-code { font-size: 10px; margin-top: 2px; }
                @media print {
                    .label { border: none; } /* Optional: remove border for actual printing */
                }
            </style>
        </head>
        <body>
            ${labelsHtml}
            <script>
                window.onload = function() { 
                    setTimeout(() => {
                        window.print();
                        window.close();
                    }, 1000); 
                };
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}
</script>

</body>
</html>