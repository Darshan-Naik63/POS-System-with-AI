<style>
    /* Hamburger menu styles */
    .menu-btn { font-size: 22px; padding: 6px 10px; cursor:pointer; border:none; background:#333; color:#fff; border-radius:4px; }
    .menu { position: fixed; top: 52px; left: 12px; background:#fff; border:1px solid #ccc; border-radius:4px; box-shadow:0 2px 6px rgba(0,0,0,0.15); display:none; min-width:180px; z-index:1000; }
    .menu.show { display:block; }
    .menu-item { padding:10px 12px; border-bottom:1px solid #eee; cursor:pointer; color:#333; text-decoration:none; display:block; }
    .menu-item:last-child { border-bottom:none; }
    .menu-item:hover { background:#f4f4f4; }
    @media print {
        .menu-btn, .menu { display: none !important; }
    }
</style>

<!-- Hamburger menu: top-left -->
<div style="position:fixed; top:12px; left:12px; z-index:1000;">
    <button id="menuBtn" class="menu-btn" aria-expanded="false" aria-controls="navMenu">≡</button>
    <div id="navMenu" class="menu" role="menu" aria-hidden="true">
        <a href="billing.php" class="menu-item" role="menuitem">Billing</a>
        <a href="analyse.php" class="menu-item" role="menuitem">Sales Analysis</a>
        <a href="barcode.php" class="menu-item" role="menuitem">Barcode Generator</a>
        <a href="add_product.php" class="menu-item" role="menuitem">Add Product</a>
        <a href="products.php" class="menu-item" role="menuitem">Products</a>
        <a href="sales.php" class="menu-item" role="menuitem">Sales</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuBtn = document.getElementById('menuBtn');
    const navMenu = document.getElementById('navMenu');
    
    if (menuBtn && navMenu) {
        menuBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            const isShown = navMenu.classList.contains('show');
            navMenu.classList.toggle('show');
            menuBtn.setAttribute('aria-expanded', !isShown);
            navMenu.setAttribute('aria-hidden', isShown);
        });
        
        document.addEventListener('click', function(e) {
            if (!navMenu.contains(e.target) && e.target !== menuBtn) {
                navMenu.classList.remove('show');
                menuBtn.setAttribute('aria-expanded', 'false');
                navMenu.setAttribute('aria-hidden', 'true');
            }
        });
    }
});
</script>
