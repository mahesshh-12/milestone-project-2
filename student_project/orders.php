<?php
include 'db.php';

// JOIN Query (Customer Order History)
$sql = "SELECT c.name, p.product_name, p.price, o.quantity, o.order_date,
        (p.price * o.quantity) AS total
        FROM orders o
        JOIN customers c ON o.customer_id = c.customer_id
        JOIN products p ON o.product_id = p.product_id
        ORDER BY o.order_date DESC";

$result = $conn->query($sql);

// Highest Value Order (Subquery)
$highest = "SELECT MAX(p.price * o.quantity) AS max_order
            FROM orders o
            JOIN products p ON o.product_id = p.product_id";

$highest_result = $conn->query($highest);
$highest_row = $highest_result->fetch_assoc();

// Most Active Customer (Subquery)
$active = "SELECT c.name, COUNT(*) AS total_orders
           FROM orders o
           JOIN customers c ON o.customer_id = c.customer_id
           GROUP BY c.customer_id
           ORDER BY total_orders DESC
           LIMIT 1";

$active_result = $conn->query($active);
$active_row = $active_result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Management</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { width: 80%; margin: auto; background: white; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid black; }
        h2 { color: blue; }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Order History</h2>

    <table>
        <tr>
            <th>Customer</th>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Date</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['total']; ?></td>
            <td><?php echo $row['order_date']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Highest Value Order</h2>
    <p><?php echo $highest_row['max_order']; ?></p>

    <h2>Most Active Customer</h2>
    <p><?php echo $active_row['name']; ?> (<?php echo $active_row['total_orders']; ?> orders)</p>

</div>

</body>
</html>