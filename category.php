
<?php
include 'connection.php';

// Fetch categories from the database
$result = $conn->query("SELECT * FROM Category");



?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
        }
        .category-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 30px;
        }
        .category-box {
            background-color: #fff;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            width: 220px;
            padding: 20px;
            text-align: center;
            transition: 0.3s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .category-box:hover {
            background-color: #fce4ec;
            transform: scale(1.03);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .category-name {
            font-size: 18px;
            font-weight: bold;
            color: #e91e63;
        }
        .category-description {
            font-size: 14px;
            color: #555;
            margin-top: 10px;
        }
        .category-box a {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>
<body>
    <h1>Our Categories</h1>
    <div class="category-container">
    <?php while ($row = $result->fetch_assoc()) { ?>
        <!-- Wrap the entire box in the link -->
        <a href="products.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit;">
            <div class="category-box">
                <div class="category-name"><?php echo htmlspecialchars($row['name']); ?></div>
                <div class="category-description"><?php echo htmlspecialchars($row['description']); ?></div>
            </div>
        </a>
    <?php } ?>
</div>



