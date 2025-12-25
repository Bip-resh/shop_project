<?php
include 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if (isset($_POST['add_to_cart'])) {
    $item_id  = $_POST['item_id'];
    $quantity = $_POST['quantity'];

    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id] += $quantity;
    } else {
        $_SESSION['cart'][$item_id] = $quantity;
    }
}

// Checkout
if (isset($_POST['checkout'])) {
    foreach ($_SESSION['cart'] as $item_id => $qty) {
        $item  = $conn->query("SELECT * FROM items WHERE id = $item_id")->fetch_assoc();
        $price = $item['selling_price'];

        $conn->query("INSERT INTO sales (total_amount) VALUES ($price * $qty)");
        $sale_id = $conn->insert_id;

        $conn->query("
            INSERT INTO sales_items (sale_id, item_id, quantity, price) 
            VALUES ($sale_id, $item_id, $qty, $price)
        ");

        $conn->query("UPDATE items SET quantity = quantity - $qty WHERE id = $item_id");
    }
    $_SESSION['cart'] = [];
}

// Handle search
$search = $_GET['q'] ?? '';
$search_query = "";
if ($search) {
    $search_safe = $conn->real_escape_string($search);
    $search_query = " AND name LIKE '%$search_safe%'";
}

$items = $conn->query("SELECT * FROM items WHERE quantity > 0 $search_query ORDER BY id DESC");
?>

<style>
    .full-height-row {
        display: flex;
        height: 100%;
        gap: 20px;
        overflow: hidden;
    }

    .items-left {
        flex: 2;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        overflow-y: auto;
    }

    .cart-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    .item-card,
    .cart-card {
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 15px;
        background: white;
    }
</style>

<div class="full-height-row">
    <!-- LEFT ITEMS -->
    <div class="items-left">
        <?php while ($item = $items->fetch_assoc()) { ?>
            <div class="card item-card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($item['name']); ?></h5>
                    <p class="card-text">Selling Price: $<?= $item['selling_price']; ?></p>
                    <p class="card-text">Available: <?= $item['quantity']; ?></p>
                    <form method="POST">
                        <input type="hidden" name="item_id" value="<?= $item['id']; ?>">
                        <input type="number" name="quantity" value="1" min="1" max="<?= $item['quantity']; ?>" class="form-control mb-2">
                        <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Add to Cart</button>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- RIGHT CART -->
    <div class="cart-right">
        <div class="cart-card">
            <h4>Receipt / Cart</h4>
            <?php if (!empty($_SESSION['cart'])) { ?>
                <table class="table table-sm">
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                    </tr>
                    <?php
                    $total = 0;
                    foreach ($_SESSION['cart'] as $id => $qty) {
                        $item = $conn->query("SELECT * FROM items WHERE id = $id")->fetch_assoc();
                        $sub  = $item['selling_price'] * $qty;
                        $total += $sub;
                        echo "<tr><td>{$item['name']}</td><td>$qty</td><td>$$sub</td></tr>";
                    }
                    ?>
                    <tr class="table-secondary">
                        <th colspan="2">Total</th>
                        <th>$<?= $total; ?></th>
                    </tr>
                </table>
                <form method="POST"><button name="checkout" class="btn btn-success w-100">Checkout</button></form>
            <?php } else { ?>
                <p>No items in cart.</p>
            <?php } ?>
        </div>
    </div>
</div>