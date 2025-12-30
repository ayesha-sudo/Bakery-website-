<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['email'])) {
    die("Please <a href='login.php'>login</a> to give feedback.");
}

$email = $_SESSION['email'];

// Get user_id from email
$userResult = $conn->prepare("SELECT user_id FROM user WHERE email = ?");
$userResult->bind_param("s", $email);
$userResult->execute();
$userResult->bind_result($user_id);
$userResult->fetch();
$userResult->close();

// Get the latest order_id for the user
$orderResult = $conn->prepare("SELECT order_id FROM orders WHERE user_id = ? ORDER BY order_id DESC LIMIT 1");
$orderResult->bind_param("i", $user_id);
$orderResult->execute();
$orderResult->bind_result($order_id);
$orderResult->fetch();
$orderResult->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = $_POST["rating"];
    $comment = $_POST["comment"];

    $stmt = $conn->prepare("INSERT INTO feedback (order_id, rating, comments) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $order_id, $rating, $comment);
    $stmt->execute();
    $success = true;
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        nav {
            background-color: #333;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
        }

        input[type="number"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #27ae60;
            color: #fff;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #2ecc71;
        }

        .success {
            text-align: center;
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav>
    <a href="signup.php">SIGNUP</a>
    <a href="product.php">PRODUCTS</a>
    <a href="cart.php">CART</a>
    <a href="about.php">ABOUT US</a>
    <a href="feedback.php">FEEDBACK</a>
</nav>

<div class="container">
    <h2>Submit Your Feedback</h2>

    <?php if (isset($success) && $success): ?>
        <p class="success">Thank you for your feedback!</p>
    <?php endif; ?>

    <form method="POST">
        <label for="rating">Rating (1 to 5):</label>
        <input type="number" name="rating" id="rating" min="1" max="5" required>

        <label for="comment">Comment:</label>
        <textarea name="comment" id="comment" rows="4" required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>
</div>

</body>
</html>
