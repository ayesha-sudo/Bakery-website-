-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2025 at 04:08 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bakery_heaven`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(100) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`, `description`) VALUES
(6, 'Cakes', 'Rich Cream cakes with icing'),
(9, 'Brownie and Pastry', 'Delicious brownies and pastries to satisfy your sweet cravings'),
(10, 'Bun and Rusk', 'Freshly baked buns and crispy rusks for a perfect snack'),
(11, 'Biscuits', 'Crispy and crunchy biscuits for every taste'),
(12, 'Gifting', 'Special gift hampers and baked goods for any occasion'),
(13, 'Best Sellers', 'Our most popular and best-selling baked goods'),
(14, 'Savories', 'Savory baked treats for every occasion');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `order_id` int(100) UNSIGNED NOT NULL,
  `rating` decimal(10,0) NOT NULL,
  `comments` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`order_id`, `rating`, `comments`) VALUES
(13, 4, 'delicius food'),
(32, 4, 'good'),
(32, 4, 'good'),
(32, 4, 'good');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(100) UNSIGNED NOT NULL,
  `user_id` int(100) UNSIGNED NOT NULL,
  `product_id` int(100) UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `quantity` int(100) NOT NULL,
  `amount` int(255) NOT NULL,
  `payment` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `product_id`, `order_date`, `quantity`, `amount`, `payment`) VALUES
(1, 1, 1, '2025-05-03', 2, 2000, '0'),
(2, 1, 21, '2025-05-03', 9, 13500, '0'),
(3, 1, 22, '2025-05-03', 1, 1200, '0'),
(4, 1, 17, '2025-05-03', 1, 1200, '0'),
(5, 1, 1, '2025-05-03', 1, 1000, 'COD'),
(6, 1, 17, '2025-05-03', 1, 1200, 'Card'),
(7, 1, 22, '2025-05-03', 1, 1200, 'COD'),
(8, 1, 21, '2025-05-03', 1, 1500, 'COD'),
(9, 1, 17, '2025-05-03', 1, 1200, 'COD'),
(10, 1, 21, '2025-05-03', 1, 1500, 'COD'),
(11, 1, 21, '2025-05-03', 1, 1500, 'COD'),
(12, 1, 21, '2025-05-03', 1, 1500, 'COD'),
(13, 1, 21, '2025-05-03', 1, 1500, 'COD'),
(28, 2, 17, '2025-05-04', 3, 3600, 'COD'),
(29, 2, 21, '2025-05-04', 1, 1500, 'COD'),
(30, 1, 17, '2025-05-05', 1, 1200, 'COD'),
(31, 1, 1, '2025-05-05', 1, 1000, 'COD'),
(32, 1, 86, '2025-05-05', 1, 2000, 'COD'),
(33, 1, 70, '2025-05-05', 1, 200, 'Card');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(100) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` int(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `category_id` int(100) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `price`, `description`, `category_id`) VALUES
(1, 'Tart Cake', 1000, 'Tart Cake is a delightful fusion of two dessert favorites — the rich, tender texture of cake ', 6),
(17, 'Mousse Cake', 1200, 'A smooth and creamy cake with a light mousse texture and rich flavor', 6),
(21, 'Rainbow Cake', 1500, 'A colorful and vibrant cake with layers of different colored sponge and creamy frosting', 6),
(22, 'Lava Cake', 1200, 'A decadent chocolate cake with a molten, gooey center that flows when cut.', 6),
(23, 'Lotus Cake', 2400, 'A delightful cake made with a blend of Lotus Biscoff biscuits and creamy filling', 6),
(24, 'Dream Cake', 2500, 'A luxurious and rich cake, layered with a delicate cream filling and frosting', 6),
(27, 'Redvelvet Cake', 1700, 'A soft, moist cake with a hint of cocoa and topped with cream cheese frosting', 6),
(28, 'Mango Cake', 1600, 'A tropical cake made with fresh mango puree and a smooth, creamy frosting', 6),
(29, 'Bloomin Cake', 1700, '\'A beautiful, flower-shaped cake decorated with vibrant frosting and edible flowers', 6),
(30, 'Berry Cake', 1800, 'A fresh cake made with a blend of mixed berries and a tangy cream frosting', 6),
(31, 'Vanilla Cake', 1000, 'A classic, soft and fluffy cake with a light vanilla flavor and creamy frosting.', 6),
(32, 'Blackforest Cake', 1200, 'A rich and indulgent cake made with layers of chocolate, cherries, and whipped cream', 6),
(33, 'Carrot Cake', 1500, 'A moist and spiced cake made with grated carrots and topped with creamy frosting', 6),
(34, 'CheeseCake', 1900, 'A creamy and smooth cheesecake with a buttery graham cracker crust', 6),
(35, 'Chocolate Cake', 1600, 'A rich and decadent chocolate cake, perfect for chocolate lovers.', 6),
(36, 'Classic Biscuits', 300, 'A timeless treat with a light, buttery crunch — perfect for pairing with tea or coffee.', 11),
(37, 'Tuti Fruitti Biscuits', 400, 'Delightfully colorful and sweet, packed with chewy bits of candied fruit in every bite.', 11),
(38, 'Butter Biscuits', 200, 'Rich, crumbly, and melt-in-your-mouth — a classic made with pure butter.', 11),
(39, 'Zeera Biscuits', 250, 'Savory and aromatic, these cumin-flavored biscuits are a traditional favorite.', 11),
(40, 'Nankhatai', 400, 'An Indian shortbread cookie that’s soft, sweet, and infused with cardamom flavor.\r\n\r\n', 11),
(41, 'Mixed Box', 600, 'A delightful assortment of our best biscuits — perfect for gifting or sharing.', 11),
(42, 'Chocolate Biscuits', 200, 'Crunchy and chocolaty, these biscuits are a chocoholic’s dream.', 11),
(43, 'Marble Biscuits', 400, 'A swirl of vanilla and chocolate flavors, these biscuits are as pretty as they are delicious', 11),
(44, 'Madelein Biscuits', 350, 'Soft, shell-shaped French sponge biscuits with a subtle buttery and lemony taste.', 11),
(45, 'Sesame Biscuits', 250, 'Nutty and crisp, these biscuits are coated in roasted sesame seeds for extra flavor.', 11),
(46, 'Puff Biscuits', 300, 'Light and flaky layers of buttery pastry, baked to golden perfection.', 11),
(47, 'Wheat Biscuits', 300, 'Made with whole wheat flour, these biscuits offer a healthy crunch with natural goodness.', 11),
(48, 'Chocolate Fudge Brownie', 220, 'Dense, gooey, and intensely chocolaty — the ultimate indulgence for fudge lovers.\r\n\r\n', 9),
(49, 'Redvelvet Brownie', 250, 'A beautiful blend of red velvet flavor and brownie texture, topped with a hint of cream cheese swirl.\r\n\r\n', 9),
(50, 'Chocolate Brownie', 150, 'Classic and moist with a deep cocoa flavor — a satisfying treat for every chocolate fan.\r\n\r\n', 9),
(51, 'Oreo Brownie', 200, 'Loaded with crunchy Oreos, this brownie delivers the perfect mix of cream, crunch, and chocolate.\r\n\r\n', 9),
(52, 'Peanutbutter Brownie', 220, 'Rich chocolate meets creamy peanut butter in this decadent, sweet-salty combination.', 9),
(53, 'Chocolate Pastry', 200, 'Soft layers of chocolate sponge filled and frosted with rich, creamy chocolate — a dream for cocoa lovers.\r\n\r\n', 9),
(54, 'Blueberry Pastry', 220, 'Light and fluffy pastry filled with sweet blueberry compote, topped with whipped cream and fresh berries.\r\n\r\n', 9),
(55, 'Pineapple Pastry', 250, 'Moist vanilla sponge layered with tangy pineapple filling and finished with a tropical whipped topping.\r\n\r\n', 9),
(56, 'Puff Pastry', 220, 'Flaky, buttery layers baked to golden perfection — perfect on its own or with sweet or savory fillings.\r\n\r\n', 9),
(57, 'Berry PuffPastry', 260, 'Crisp puff pastry loaded with mixed berry filling, offering a sweet and tart burst in every bite.\r\n\r\n', 9),
(58, 'Chocolate PuffPastry', 230, 'Delicate puff layers wrapped around molten chocolate — a warm, irresistible treat.\r\n\r\n', 9),
(59, 'Chocolate Pie', 620, 'Rich chocolate ganache in a buttery pie crust, topped with a silky chocolate glaze.\r\n\r\n', 9),
(60, 'Apple Pie', 700, 'Classic spiced apple filling in a flaky crust — sweet, cinnamon-kissed, and perfectly comforting.\r\n\r\n', 9),
(61, 'Berry Pie', 750, 'A medley of berries baked in a golden crust, offering a sweet and tangy bite that bursts with flavor.', 9),
(62, 'Regular Bun', 350, 'Soft, fluffy, and freshly baked — perfect for sandwiches or a simple snack.\r\n\r\n', 10),
(63, 'Oats Bun', 350, 'Healthy whole wheat buns sprinkled with hearty oats for a nutritious twist.\r\n\r\n', 10),
(64, 'Maska Bun', 250, 'Classic Mumbai-style sweet bun layered generously with fresh butter — melt-in-your-mouth goodness.\r\n\r\n', 10),
(65, 'Croissant', 300, 'Light, flaky French pastry with buttery layers and a golden crust — a timeless breakfast favorite.\r\n\r\n', 10),
(66, 'Honey Croissant', 400, 'Golden croissant glazed with natural honey for a delicate sweetness in every bite.\r\n\r\n', 10),
(67, 'Chocolate Croissant', 450, 'Buttery, crisp croissant filled with rich chocolate — indulgent and irresistible.\r\n\r\n', 10),
(68, 'Bread', 250, 'Soft, oven-fresh loaf perfect for toast, sandwiches, or just a warm slice with butter.\r\n\r\n', 10),
(69, 'Raisin Rusk', 260, 'Twice-baked bread slices enriched with sweet raisins — crunchy, sweet, and ideal with tea.\r\n\r\n', 10),
(70, 'Rusk', 200, 'Crispy, golden-brown baked bread slices — a traditional teatime treat with a satisfying crunch.\r\n\r\n', 10),
(71, 'Cheese Bourekas', 90, 'Flaky pastry pockets stuffed with a rich, savory cheese filling — a Middle Eastern delight.\r\n\r\n', 14),
(72, 'Rolls', 50, 'Soft and golden rolls filled with flavorful spiced veggies or meat, perfect as a snack or light meal.\r\n\r\n', 14),
(73, 'Chicken Patties', 40, 'Crispy, golden puff pastry filled with spiced minced chicken — a bakery favorite.\r\n\r\n', 14),
(74, 'Shawarma', 120, 'Succulent spiced chicken wrapped in soft bread with tangy sauces and fresh veggies — bold Middle Eastern flavor.\r\n\r\n', 14),
(75, 'Burger', 150, 'Juicy, grilled patty layered with fresh toppings and sauces in a soft bun — a hearty, satisfying meal.\r\n\r\n', 14),
(76, 'Cheese Twist', 110, 'Twisted puff pastry sticks with a cheesy, buttery crunch — perfect as a savory snack.\r\n\r\n', 14),
(77, 'Cheese Pizza', 200, 'Classic pizza with a rich tomato base and a generous topping of gooey, melted cheese.\r\n\r\n', 14),
(78, 'Chicken Quesadilla', 150, 'Grilled tortilla filled with spiced chicken, cheese, and peppers — warm, cheesy, and flavorful.\r\n\r\n', 14),
(79, 'Samosa', 40, 'Golden, crisp pastry triangles filled with spiced potatoes or meat — a timeless Indian street food favorite.\r\n\r\n', 14),
(80, 'Club Sandwich', 200, 'Triple-layered sandwich packed with chicken, egg, veggies, and sauces — the utimate bit', 14),
(81, 'Build Your Own Basket', 2200, 'Customize a delightful gift basket with your favorite selection of treats — perfect for any celebration or personal touch.\r\n\r\n', 12),
(82, 'Special Chocolate Box', 2000, 'An elegant assortment of handcrafted chocolates, perfect for gifting or indulging in rich, luxurious flavors.\r\n\r\n', 12),
(83, 'Special Cake Box', 2000, 'A curated box of mini cakes or cake slices, offering a variety of flavors for the ultimate cake lover’s experience.\r\n\r\n', 12),
(84, 'Pastry Box', 1700, 'A premium selection of our finest pastries, each crafted with layers of flavor — ideal for tea-time or gifting.\r\n\r\n', 12),
(85, 'Brownie Box', 2000, 'A rich mix of our most loved brownies — fudgy, nutty, and indulgent — all in one gift-worthy box.\r\n\r\n', 12),
(86, 'Cookie Box', 2000, 'A collection of crispy, chewy, and buttery cookies in assorted flavors — perfect for sharing or savoring solo.', 12),
(87, 'Oreo Brownie', 200, 'Loaded with crunchy Oreos, this brownie delivers the perfect mix of cream, crunch, and chocolate.', 13),
(88, 'Nutty Brownie', 220, 'Loaded with crunchy nuts, this brownie delivers the perfect mix of cream, crunch, and chocolate.', 9),
(89, 'Rainbow Cake', 1500, 'A colorful and vibrant cake with layers of different colored sponge and creamy frosting', 13),
(90, 'Club Sandwich', 200, 'Triple-layered sandwich packed with chicken, egg, veggies, and sauces — the utimate bit', 13);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(100) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` int(100) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `email`, `contact`, `address`) VALUES
(1, 'Aisha nafees', 'ayeshanaf38@gmail.com', 2147483647, 'karachi'),
(3, 'warda khan', 'wk34@gmail.com', 2147483647, 'karachi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD KEY `fk_feedback_order_id` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_user_id` (`user_id`),
  ADD KEY `fk_orders_product_id` (`product_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_category_id` (`category_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_product_id` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`);

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `fk_product_category_id` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
