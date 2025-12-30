<?php
session_start();

// Check login
if (!isset($_SESSION['email'])) {
    die("Please <a href='login.php'>login</a> to place an order.");
}

// Check cart
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    die("Your cart is empty. <a href='product.php'>Shop now</a>.");
}

// DB connection
$conn = new mysqli("localhost", "root", "", "bakery_heaven");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = false;
$email = $_SESSION['email'];
$sql = "SELECT user_id FROM user WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

$order_date = date('Y-m-d');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = trim($_POST['payment']);

    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['id'];
        $quantity = $item['quantity'];
        $amount = $item['price'] * $quantity;

        $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, order_date, quantity, amount, payment) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisids", $user_id, $product_id, $order_date, $quantity, $amount, $payment_method);
        $stmt->execute();
    }

    unset($_SESSION['cart']);
    $success = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Place Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 40px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        label {
            display: block;
            margin-top: 20px;
            font-weight: bold;
        }
        select, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #27ae60;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #2ecc71;
        }
        .success {
            background: #dff0d8;
            color: #2e7d32;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Place Your Order</h2>

    <?php if ($success): ?>
        <div class="success">
            ✅ Your order has been placed successfully!
            <br><br>
            <a href="product.php">Continue Shopping</a>
        </div>
    <?php else: ?>
        <form method="post">
            <label for="payment">Select Payment Method:</label>
            <select name="payment" id="payment" required>
                <option value="">-- Select --</option>
                <option value="COD">Cash on Delivery</option>
                <option value="Card">Card</option>
            </select>
            <button type="submit">Place Order</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
