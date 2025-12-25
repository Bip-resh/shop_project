<?php
include 'db.php';

// Handle new item submission
if (isset($_POST['item_name'])) {
    $item_name = $conn->real_escape_string($_POST['item_name']);
    $cost_price = (float)$_POST['cost_price'];
    $selling_price = (float)$_POST['selling_price'];
    $item_qty = (int)$_POST['quantity'];

    $insert_item = $conn->query("
        INSERT INTO items (name, cost_price, selling_price, quantity)
        VALUES ('$item_name', $cost_price, $selling_price, $item_qty)
    ");

    if ($insert_item) {
        $new_item_id = $conn->insert_id;
        $conn->query("
            INSERT INTO stock_history (item_id, quantity_added)
            VALUES ($new_item_id, $item_qty)
        ");
        header("Location: add_item.php");
        exit();
    } else {
        echo "Error inserting item: " . $conn->error;
    }
}

// Handle search
$search = $_GET['q'] ?? '';
$search_query = "";
if ($search) {
    $search_safe = $conn->real_escape_string($search);
    $search_query = " AND name LIKE '%$search_safe%'";
}

// Fetch available items
$items = $conn->query("SELECT * FROM items WHERE 1 $search_query ORDER BY id DESC");
?>

<style>
    .full-height-row {
        display: flex;
        height: 100%;
        gap: 20px;
        overflow: hidden;
    }

    .left-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    .right-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    .card {
        border-radius: 14px;
        background: white;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .card h4 {
        margin-bottom: 15px;
    }

    form label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    form input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    form button {
        background: #0d6efd;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    form button:hover {
        background: #0b5ed7;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th,
    table td {
        padding: 12px;
        border: 1px solid #ccc;
        text-align: left;
    }

    table th {
        background: #e9ecef;
        font-weight: bold;
    }

    .card table {
        max-height: 400px;
        overflow-y: auto;
        display: block;
    }
</style>

<!-- Search Form -->
<div class="mb-3">
    <form method="GET" action="add_item.php" class="d-flex w-50">
        <input type="text" name="q" class="form-control" placeholder="Search available items..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary ms-2">Search</button>
    </form>
</div>

<div class="full-height-row">
    <!-- LEFT: ADD ITEM FORM -->
    <div class="left-col">
        <div class="card">
            <h4>Add New Item</h4>
            <form method="POST">
                <label>Item Name</label>
                <input type="text" name="item_name" required>

                <label>Cost Price ($)</label>
                <input type="number" step="0.01" name="cost_price" required>

                <label>Selling Price ($)</label>
                <input type="number" step="0.01" name="selling_price" required>

                <label>Quantity</label>
                <input type="number" name="quantity" required>

                <button type="submit">Add Item</button>
            </form>
        </div>
    </div>

    <!-- RIGHT: AVAILABLE ITEMS -->
    <div class="right-col">
        <div class="card">
            <h4>Available Items</h4>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Cost Price</th>
                    <th>Selling Price</th>
                    <th>Quantity</th>
                </tr>
                <?php
                if ($items->num_rows > 0) {
                    while ($row = $items->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['name']}</td>
                                <td>\${$row['cost_price']}</td>
                                <td>\${$row['selling_price']}</td>
                                <td>{$row['quantity']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No items found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>