<?php
include 'db.php';

// Handle search
$search = $_GET['q'] ?? '';
$search_query = "";
if ($search) {
    $search_safe = $conn->real_escape_string($search);
    // Filter sales by item name
    $search_query = " AND i.name LIKE '%$search_safe%'";
}

// Fetch sales history
$sales = $conn->query("
    SELECT s.id AS sale_id, s.total_amount, s.created_at, si.item_id, si.quantity, si.price, i.name
    FROM sales s
    JOIN sales_items si ON s.id = si.sale_id
    JOIN items i ON si.item_id = i.id
    WHERE 1 $search_query
    ORDER BY s.created_at DESC
");

// Fetch stock history
$stock = $conn->query("
    SELECT sh.*, i.name, i.selling_price
    FROM stock_history sh
    JOIN items i ON sh.item_id = i.id
    WHERE 1 $search_query
    ORDER BY sh.added_at DESC
");
?>

<style>
    .full-height-row {
        display: flex;
        gap: 20px;
        height: 100%;
        overflow: hidden;
    }

    .col-half {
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

    h4 {
        margin-bottom: 15px;
    }

    /* Table styling */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th,
    table td {
        padding: 12px;
        border: 1px solid #ccc;
        text-align: left;
        vertical-align: top;
    }

    table th {
        background: #e9ecef;
        font-weight: bold;
    }

    /* Scrollable table inside card */
    .card table {
        max-height: 400px;
        overflow-y: auto;
        display: block;
    }
</style>

<!-- Search Form -->
<div class="mb-3">
    <form method="GET" action="history.php" class="d-flex w-50">
        <input type="text" name="q" class="form-control" placeholder="Search by item name..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary ms-2">Search</button>
    </form>
</div>

<div class="full-height-row">
    <!-- LEFT SIDE: SALES HISTORY -->
    <div class="col-half">
        <div class="card">
            <h4>Sales History</h4>
            <table>
                <tr>
                    <th>Sale ID</th>
                    <th>Items</th>
                    <th>Total Amount</th>
                    <th>Date</th>
                </tr>
                <?php
                $current_sale = 0;
                $items_text = "";
                $total_amount_display = 0;

                if ($sales->num_rows > 0) {
                    while ($row = $sales->fetch_assoc()) {
                        if ($current_sale != $row['sale_id']) {
                            if ($current_sale != 0) {
                                echo "<tr>
                                        <td>{$current_sale}</td>
                                        <td>{$items_text}</td>
                                        <td>\${$total_amount_display}</td>
                                        <td>{$created_at}</td>
                                      </tr>";
                            }
                            $current_sale = $row['sale_id'];
                            $items_text = "{$row['name']} (x{$row['quantity']}, \${$row['price']} each)";
                            $total_amount_display = $row['total_amount'];
                            $created_at = $row['created_at'];
                        } else {
                            $items_text .= ", {$row['name']} (x{$row['quantity']}, \${$row['price']} each)";
                        }
                    }
                    // Last sale
                    echo "<tr>
                            <td>{$current_sale}</td>
                            <td>{$items_text}</td>
                            <td>\${$total_amount_display}</td>
                            <td>{$created_at}</td>
                          </tr>";
                } else {
                    echo "<tr><td colspan='4'>No sales found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <!-- RIGHT SIDE: STOCK ADDED HISTORY -->
    <div class="col-half">
        <div class="card">
            <h4>Stock Added History</h4>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Quantity Added</th>
                    <th>Price</th>
                    <th>Date</th>
                </tr>
                <?php
                if ($stock->num_rows > 0) {
                    while ($st = $stock->fetch_assoc()) {
                        $price_display = "$" . $st['selling_price'];
                        echo "<tr>
                                <td>{$st['id']}</td>
                                <td>{$st['name']}</td>
                                <td>{$st['quantity_added']}</td>
                                <td>{$price_display}</td>
                                <td>{$st['added_at']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No stock history found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>