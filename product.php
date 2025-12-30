<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bakery_heaven");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add to Cart action
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM product WHERE id = $product_id");

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product['id']) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = array(
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => 1
            );
        }
    }

    header("Location: product.php"); // redirect
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .navbar {
            background-color: #2c3e50;
            overflow: hidden;
            padding: 10px 0;
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        .navbar a {
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .navbar a:hover,
        .navbar a.active {
            background-color: #e67e22;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-top: 20px;
        }

        .category-container {
            width: 90%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .category {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .category h2 {
            font-size: 2em;
            color: #34495e;
            margin-bottom: 10px;
        }

        .category p {
            font-size: 1.1em;
            color: #7f8c8d;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .product {
            background-color: #fff;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .product img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .product h3 {
            font-size: 1.4em;
            color: #3498db;
            margin: 0 0 10px;
        }

        .product .price {
            font-size: 1.2em;
            color: #e74c3c;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .product p {
            color: #7f8c8d;
            font-size: 1em;
            margin-bottom: 10px;
        }

        .add-to-cart {
            background-color: #f39c12;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .add-to-cart:hover {
            background-color: #e67e22;
        }

        @media (max-width: 768px) {
            .category-container {
                width: 95%;
            }

            .products {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .products {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <a class="active" href="index.php">Home</a>
    <a href="signup.php">SIGNUP</a>
    <a href="product.php">PRODUCTS</a>
    <a href="cart.php">CART</a>
    <a href="feedback.php">FEEDBACK</a>
    <a href="about.php">ABOUT US</a>
</div>

<h1>Our Products</h1>

<div class="category-container">
<?php
// Fetch categories
$categorySql = "SELECT * FROM category";
$categoryResult = $conn->query($categorySql);

if ($categoryResult->num_rows > 0) {
    while ($categoryRow = $categoryResult->fetch_assoc()) {
        echo "<div class='category'>";
        echo "<h2>" . htmlspecialchars($categoryRow['name']) . "</h2>";
        echo "<p>" . htmlspecialchars($categoryRow['description']) . "</p>";

        $categoryId = $categoryRow['id'];
        $productSql = "SELECT * FROM product WHERE category_id = $categoryId";
        $productResult = $conn->query($productSql);


        echo "<div class='products'>";
        if ($productResult->num_rows > 0) {
            while ($productRow = $productResult->fetch_assoc()) {
                // Product image mapping
                switch (strtolower($productRow['name'])) {
                    case 'tart cake':
                        $productImageUrl = 'https://glutenfreecuppatea.co.uk/wp-content/uploads/2021/12/gluten-free-chocolate-caramel-tart-recipe-featured.jpg';
                        break;
                    case 'mousse cake':
                        $productImageUrl = 'https://static01.nyt.com/images/2023/10/27/multimedia/27cakerex-plzm/27cakerex-plzm-threeByTwoMediumAt2X.jpg';
                        break;
                    case 'rainbow cake':
                        $productImageUrl = 'https://www.simplyrecipes.com/thmb/nHiUfRfn_ueVG3PwONYSF5SIous=/1500x0/filters:no_upscale():max_bytes
(150000):strip_icc()/Simply-Recipes-Rainbow-Layer-Cake-Lead-6-873233f5124b4c5a8ab045f65476aa9d.jpg';
                        break;
                    case 'apple pie':
                        $productImageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4b/Apple_pie.jpg/640px-Apple_pie.jpg';
                        break;
                    case 'cheese pizza':
                        $productImageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d3/Supreme_pizza.jpg/640px-Supreme_pizza.jpg';
                        break;
                    case 'lava cake':
                            $productImageUrl = 'https://freshaprilflours.com/wp-content/uploads/2021/02/red-velvet-lava-cakes-6.jpg';
                        break;
                    case 'lotus cake':
                            $productImageUrl = 'https://layers.pk/wp-content/uploads/2021/11/Lotus.jpg';
                        break;
                    case 'dream cake':
                            $productImageUrl = 'https://bakewareindia.com/cdn/shop/products/bakewareind-dream-cake-tin-55x3inch-159884_1445x.jpg?v=1689161629';
                        break;
                    case 'redvelvet cake':
                            $productImageUrl = 'https://www.homecookingadventure.com/wp-content/uploads/2022/01/red_velvet_cake_mainimage1.jpg';
                        break;
                    case 'mango cake':
                            $productImageUrl = 'https://www.portosbakery.com/wp-content/uploads/2023/06/item_212-600x400.png';
                        break;
                    case 'bloomin cake':
                            $productImageUrl = 'https://i0.wp.com/sownsow.com/wp-content/uploads/2021/03/How-to-make-a-pressed-edible-flower-
cake-Image-1.jpg?resize=725%2C483&ssl=1';
                        break;
                    case 'berry cake':
                            $productImageUrl = 'https://preppykitchen.com/wp-content/uploads/2022/05/Naked-Cake-Recipe-Card.jpg';
                        break;
                    case 'vanilla cake':
                            $productImageUrl = 'https://i.ytimg.com/vi/nfFrxw0kxYc/maxresdefault.jpg';
                        break;
                    case 'carrot cake':
                            $productImageUrl = 'https://www.bhg.com/thmb/ampnQGKHQeKYz094Pc_tgySnXRA=/4000x0/filters:no_upscale():strip_icc()/bhg-recipe
-layer-cakes-best-loved-carrot-cake-Hero-01-de4fa105721e4b27bf4a21373e147092.jpg';
                        break;
                    case 'blackforest cake':
                            $productImageUrl = 'https://i.ytimg.com/vi/4g0WUw_dCvQ/maxresdefault.jpg';
                        break;
                    case 'chocolate cake':
                            $productImageUrl = 'https://giftspak.com/wp-content/uploads/2022/03/Belgian-Chocolate-Cake1.jpg';
                        break;
                    case 'cheesecake':
                            $productImageUrl = 'https://www.marthastewart.com/thmb/jiizH9H6Tu-0Z2AfFxKQzgb90Q0=/1500x
0/filters:no_upscale():max_bytes(150000):strip_icc()/MSL-340227-raspberry-swirl-cheesecake-hero-horiz-0723-47d
500d29b1c4d3ba877c4edb88e4cca.jpg';
                        break;
                    case 'chocolate fudge brownie':
                            $productImageUrl = 'https://www.inspiredtaste.net/wp-content/uploads/2024/01/Brownies-Recipe-Video.jpg';
                        break;
                    case 'redvelvet brownie':
                            $productImageUrl = 'https://www.bettycrocker.co.uk/wp-content/uploads/2023/07/red-velvet-espresso-and-cream-brownies-hero.jpg';
                        break;
                     case 'chocolate brownie':
                            $productImageUrl = 'https://mooreapplianceservice.com/wp-content/uploads/2020/04/types-of-brownies.jpeg';
                        break;
                     case 'oreo brownie':
                            $productImageUrl = 'https://www.31daily.com/wp-content/uploads/2021/02/Oreo-Brownies-6-1-of-1-Horinzontal-scaled.jpg';
                        break;
                     case 'nutty brownie':
                            $productImageUrl = 'https://images.coplusk.net/project_images/185448/image/107786_2F2015-03-03-210946-Raw%2BWalnut%2BBrownies.jpg';
                        break;
                    case 'peanutbutter brownie':
                            $productImageUrl = 'https://www.southernliving.com/thmb/6_3SO5RuIKAdalRq2Zfq_d7a0Ks=/1500x0/filters:no_upscale
():max_bytes(150000):strip_icc()/Peanutbutter_Brownies_013-1a21266a2ec540ceb7346e99fe4eecd4.jpg';
                        break;
                    case 'chocolate pastry':
                            $productImageUrl = 'https://sendflowers.pk/wp-content/uploads/2019/06/Chocolate-Pastries-12-Pcs-SendFlowers.pk_.png';
                        break;
                    case 'blueberry pastry':
                            $productImageUrl = 'https://hotchocolatehits.com/wp-content/uploads/2020/06/blueberry-brownie-cheesecake_cake.jpg';
                        break;
                    case 'pineapple pastry':
                            $productImageUrl = 'https://modernomanbakery.com/wp-content/uploads/2021/01/pineapple-pastry.jpg';
                        break;
                     case 'puff pastry':
                            $productImageUrl = 'https://www.tastingtable.com/img/gallery/7-types-of-pastries-explained/intro-1697640224.jpg';
                        break;
                    case 'berry puffpastry':
                            $productImageUrl = 'https://dfwblobstorage.blob.core.windows.net/images/Recipe/Strawberry-Gouda-Flowers-wc.jpg';
                        break;
                    case 'chocolate puffpastry':
                            $productImageUrl = 'https://www.sugarsaltmagic.com/wp-content/uploads/2024/02/Chocolate-Puff-Pastries-16FEAT-480x270.jpg';
                        break;
                     case 'chocolate pie':
                            $productImageUrl = 'https://www.verybestbaking.com/sites/g/files/jgfbjl326/files/srh_recipes/fc8dd36d74da6068246e24b3547c5afb.jpg';
                        break;
                     case 'berry pie':
                            $productImageUrl = 'https://jusrol.com/wp-content/uploads/2022/08/Cherry_Pie_with_French_Vanilla.jpg';
                        break;
                    case 'classic biscuits':
                            $productImageUrl = 'https://i.dawn.com/primary/2021/08/610ed44c07c07.jpg';
                        break;
                    case 'tuti fruitti biscuits':
                            $productImageUrl = 'https://qph.cf2.quoracdn.net/main-qimg-a705e21576e75a74d0d88e4e2929b22a-pjlq';
                        break;
                    case 'butter biscuits':
                            $productImageUrl = 'https://thesaltedpepper.com/wp-content/uploads/2023/12/Danish-Butter-Cookies-fb.jpg';
                        break;
                    case 'zeera biscuits':
                            $productImageUrl = 'https://tiimg.tistatic.com/fp/1/007/542/deliciosu-sweet-taste-crispy-jeera-mix-sweet-bakery-biscuits-for-tea-time-795.jpg';
                        break;
                    case 'nankhatai':
                            $productImageUrl = 'https://i.ytimg.com/vi/duBwUH5S65c/maxresdefault.jpg';
                        break;
                    case 'mixed box':
                            $productImageUrl = 'https://i.ytimg.com/vi/vyfnUKD929g/maxresdefault.jpg';
                        break;
                     case 'regular bun':
                            $productImageUrl = 'https://www.shutterstock.com/image-photo/homemade-dinner-buns-served-red-260nw-570182620.jpg';
                        break;
                     case 'oats bun':
                            $productImageUrl = 'https://bojongourmet.com/wp-content/uploads/2013/01/honey-oat-beer-buns1.jpg';
                        break;
                     case 'maska bun':
                            $productImageUrl = 'https://www.thespruceeats.com/thmb/ExWf6uQ7Tu4HIwAXx3DgB92rQz8=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/homemade
-slider-buns-3062253_hero-01-1dcdc448948a4b7caf7368fec7aaa20e.jpg';
                        break;
                     case 'croissant':
                            $productImageUrl = 'https://img.delicious.com.au/RzgR3kXD/w1200/del/2015/12/cornetti-italian-croissants-24713-1.jpg';
                        break;
                     case 'honey croissant':
                            $productImageUrl = 'https://images.food52.com/XHm5BmeTMUYhv7xKTMZSyvRjEvI=/2016x1344/b2d9941f-3089-4fea-a3fc-4e9f80451fef--2021-0211_croissants_bake-it-up-a-notch_3x2_rocky-luten_034.jpg';
                        break;
                     case 'chocolate croissant':
                            $productImageUrl = 'https://www.dessertfortwo.com/wp-content/uploads/2015/01/chocolate-croissants-h.jpg';
                        break;
                    case 'bread':
                            $productImageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/71/Anadama_bread_%281%29.jpg/1200px-Anadama_bread_%281%29.jpg';
                        break;
                    case 'raisin rusk':
                            $productImageUrl = 'https://taste.co.za/wp-content/uploads/2022/11/Rum-and-raisin-rusks.jpg';
                        break;
                    case 'rusk':
                            $productImageUrl = 'https://newdilpasand.com/wp-content/uploads/2022/03/Rusk.jpg';
                        break;
                    case 'chocolate biscuits':
                            $productImageUrl = 'https://i.ytimg.com/vi/XAFnIPbaxQw/maxresdefault.jpg';
                        break;
                    case 'marble biscuits':
                            $productImageUrl = 'https://static.tossdown.com/images/03d0e238-28da-4df7-b39d-d377f67f7b02.webp';
                        break;
                    case 'madelein biscuits':
                            $productImageUrl = 'https://dmn-dallas-news-prod.cdn.arcpublishing.com/resizer/v2/ZWXCNNB65EHW2BWFQDG3PWWIRA.jpg?auth=2b853310b6e24b1785b5ccebcb40adaf
486b2dafe9d38e2f22290af45add0bf4&height=934&width=1660&smart=true&quality=40';
                        break;
                    case 'sesame biscuits':
                            $productImageUrl = 'https://www.albazaarmarket.com/wp-content/uploads/2023/09/Sesame-Cookies-3.jpg';
                        break;
                    case 'puff biscuits':
                            $productImageUrl = 'https://m.media-amazon.com/images/I/61jI7b+O0uL._AC_UF1000,1000_QL80_.jpg';
                        break;
                    case 'wheat biscuits':
                            $productImageUrl = 'https://cdn2.momjunction.com/wp-content/uploads/2020/10/Biscuits-for-babies.jpg.webp';
                        break;
                    case 'cheese bourekas':
                            $productImageUrl = 'https://toriavey.com/images/2012/02/Cheese-Bourekas-Main1.jpg';
                        break;
                    case 'rolls':
                            $productImageUrl = 'https://www.manusmenu.com/wp-content/uploads/2015/01/1-Chicken-Spring-Rolls-9-1-of-1.jpg';
                        break;
                    case 'chicken patties':
                            $productImageUrl = 'https://newdilpasand.com/wp-content/uploads/2022/03/Chicken-Patties.jpg';
                        break;
                    case 'shawarma':
                            $productImageUrl = 'https://food.fnr.sndimg.com/content/dam/images/food/fullset/2016/7/19/1/KC1009H_Horizontal-Chicken-Shawarma-Wrap_s4x3.jpg.rend.hgtvcom.1280.720.suffix/1470798269164.jpeg';
                        break;
                    case 'burger':
                            $productImageUrl = 'https://www.onceuponachef.com/images/2024/02/bulgogi-burgers-1.jpg';
                        break;
                    case 'cheese twist':
                            $productImageUrl = 'https://www.shutterstock.com/image-photo/cheese-sticks-made-puff-pastry-600nw-2283915201.jpg';
                        break;
                    case 'samosa':
                            $productImageUrl = 'data:image/jpeg;base64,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';
                        break;
                     case 'club sandwich':
                            $productImageUrl = 'https://www.modernbakery.com/images/Products/Snack/sandwich_cat_image.jpg';
                        break;
                     case 'build your own basket':
                            $productImageUrl = 'https://i.pinimg.com/564x/61/98/9b/61989b63669a8aae710c805c20e7f16b.jpg';
                        break;
                    case 'special chocolate box':
                            $productImageUrl = 'https://assets.winni.in/product/primary/2022/2/57895.jpeg?dpr=1&w=600';
                        break;
                    case 'special cake box':
                            $productImageUrl = 'https://www.ipfkart.com/wp-content/uploads/2023/05/BK78.jpg';
                        break;
                     case 'pastry box':
                            $productImageUrl = 'https://bestoprint.com/cdn/shop/products/BestoPrint-Custom-Dessert-Boxes-Printing.jpg?v=1671364877';
                        break;
                     case 'brownie box':
                            $productImageUrl = 'https://cupcakecentral.com.au/cdn/shop/products/DESSERTBOX.jpg?v=1681893498';
                        break;
                    case 'cookie box':
                            $productImageUrl = 'https://www.broadwaybasketeers.com/resources/prod_images/sympathy-wishes-pastry-gift-box-4.jpg';
                        break;
                    case 'chicken quesadilla':
                            $productImageUrl = 'https://www.flavcity.com/wp-content/uploads/2021/04/quesadilla.jpg';
                        break;
                    default:
                        $productImageUrl = 'https://via.placeholder.com/300?text=Bakery+Item';
                }



                echo "<div class='product'>";
                echo "<img src='" . $productImageUrl . "' alt='" . htmlspecialchars($productRow['name']) . "'>";
                echo "<h3>" . htmlspecialchars($productRow['name']) . "</h3>";
                echo "<p class='price'>$" . htmlspecialchars($productRow['price']) . "</p>";
                echo "<p>" . htmlspecialchars($productRow['description']) . "</p>";
                echo "<a href='product.php?action=add&id=" . $productRow['id'] . "' class='add-to-cart'>Add to Cart</a>";

                echo "</div>";
            }
        } else {
            echo "<p>No products in this category.</p>";
        }
        echo "</div>"; // .products
        echo "</div>"; // .category
    }
} else {
    echo "<p>No categories found.</p>";
}

$conn->close();
?>
</div>

</body>
</html>


