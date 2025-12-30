<?php
session_start();

// Handle item removal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_index'])) {
        $indexToRemove = $_POST['remove_index'];
        if (isset($_SESSION['cart'][$indexToRemove])) {
            unset($_SESSION['cart'][$indexToRemove]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
        }
    }

    // Handle quantity update
    if (isset($_POST['update_index']) && isset($_POST['new_quantity'])) {
        $indexToUpdate = $_POST['update_index'];
        $newQuantity = intval($_POST['new_quantity']);
        if ($newQuantity > 0 && isset($_SESSION['cart'][$indexToUpdate])) {
            $_SESSION['cart'][$indexToUpdate]['quantity'] = $newQuantity;
        }
    }

    // Handle clear cart
    if (isset($_POST['clear_cart'])) {
        unset($_SESSION['cart']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #3498db;
            color: white;
        }

        table td {
            background-color: #f9f9f9;
        }

        .total {
            font-size: 1.2em;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }

        .btn, .btn-update, .btn-remove, .btn-clear {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn {
            background-color: #2ecc71;
            color: white;
            margin-top: 20px;
            display: inline-block;
        }

        .btn:hover {
            background-color: #27ae60;
        }

        .btn-update {
            background-color: #f39c12;
            color: white;
            margin-left: 5px;
        }

        .btn-update:hover {
            background-color: #e67e22;
        }

        .btn-remove {
            background-color: #e74c3c;
            color: white;
        }

        .btn-remove:hover {
            background-color: #c0392b;
        }

        .btn-clear {
            background-color: #95a5a6;
            color: white;
            float: right;
            margin-bottom: 10px;
        }

        .btn-clear:hover {
            background-color: #7f8c8d;
        }

        .empty-cart {
            text-align: center;
            font-size: 1.2em;
            margin-top: 30px;
        }

        .empty-cart a {
            text-decoration: none;
            color: #3498db;
            font-weight: bold;
        }

        .empty-cart a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <?php
    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        echo "<h1>Your Cart</h1>";

        // Clear Cart Button
        echo "<form method='post' style='margin-bottom: 10px; text-align: right;'>
                <button type='submit' name='clear_cart' class='btn-clear'>Clear Cart</button>
              </form>";

        echo "<table>";
        echo "<tr><th>Product Name</th><th>Quantity</th><th>Price</th><th>Total</th><th>Actions</th></tr>";

        $totalAmount = 0;
        foreach ($_SESSION['cart'] as $index => $item) {
            $total = $item['quantity'] * $item['price'];
            echo "<tr>
                    <td>" . htmlspecialchars($item['name']) . "</td>
                    <td>
                        <form method='post' style='display:inline;'>
                            <input type='number' name='new_quantity' value='" . $item['quantity'] . "' min='1' style='width: 60px;'>
                            <input type='hidden' name='update_index' value='" . $index . "'>
                            <button type='submit' class='btn-update'>Update</button>
                        </form>
                    </td>
                    <td>$" . $item['price'] . "</td>
                    <td>$" . $total . "</td>
                    <td>
                        <form method='post' style='display:inline;'>
                            <input type='hidden' name='remove_index' value='" . $index . "'>
                            <button type='submit' class='btn-remove'>Remove</button>
                        </form>
                    </td>
                  </tr>";
            $totalAmount += $total;
        }

        echo "</table>";
        echo "<p class='total'>Total Amount: $" . $totalAmount . "</p>";
        echo "<a href='order.php' class='btn'>Proceed to Checkout</a>";
    } else {
        echo "<div class='empty-cart'>
                <p>Your cart is empty.</p>
                <a href='product.php'>Continue Shopping</a>
              </div>";
    }
    ?>
</div>

</body>
</html>



