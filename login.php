<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    // Only allow Gmail addresses
    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        $error = "Only Gmail addresses are allowed.";
    } else {
        // Check if user exists in the database
        $sql = "SELECT * FROM User WHERE email = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $_SESSION['email'] = $email;
            header("Location: product.php"); // ✅ Redirect to categories
            exit();
        } else {
            $error = "Invalid Gmail. Please sign up first.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            background: #f4f4f8;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background-color: white;
            padding: 30px 25px;
            border-radius: 10px;
            box-shadow: 0px 5px 12px rgba(0, 0, 0, 0.1);
            width: 320px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        input[type="email"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type="submit"] {
            background-color: #4285f4;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #357ae8;
        }

        .message {
            color: red;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Gmail Login</h2>
    <?php if (isset($error)) { echo "<div class='message'>$error</div>"; } ?>
    <form method="POST" action="login.php" onsubmit="return validateGmail()">
        <input type="email" name="email" id="email" placeholder="Enter Gmail address" required>
        <input type="submit" value="Login">
    </form>
</div>

<script>
    function validateGmail() {
        const email = document.getElementById('email').value;
        const pattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
        if (!pattern.test(email)) {
            alert("Only Gmail addresses are allowed.");
            return false;
        }
        return true;
    }
</script>

</body>
</html>


