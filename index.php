<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bakery Heaven</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .navbar {
      background-color: #333;
      display: flex;
      justify-content: center;
      padding: 10px 0;
    }
    .navbar a {
      color: #f2f2f2;
      text-decoration: none;
      padding: 14px 20px;
      transition: background-color 0.3s;
    }
    .navbar a:hover {
      background-color: #575757;
      color: white;
    }
    .navbar a.active {
      background-color: #04AA6D;
      color: white;
    }
    .content {
      padding: 20px;
      text-align: center;
    }
    footer {
      text-align: center;
      padding: 20px;
      background-color: #f8f9fa;
      margin-top: 40px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <a class="active" href="index.php">Home</a>
  <a href="signup.php">Sign Up</a>
  <a href="product.php">Product</a>
  <a href="cart.php">Cart</a>
  <a href="feedback.php">Feedback</a>
  <a href="about.php">About Us</a>
</div>

<!-- Hero Image -->
<div class="container-fluid bg-secondary p-3">
  <div class="row">
    <div class="col-12">
      <img src="https://hobnob.pk/_next/image?url=https%3A%2F%2Fmenu.indolj.pk%2Fupload%2F1717761106-HOBNOB-EID-UL-ADHA.jpg&w=1920&q=75" 
           class="img-fluid" alt="Bakery Heaven Hero">
    </div>
  </div>
</div>

<!-- Welcome Message -->
<div class="container-fluid bg-light text-secondary">
  <div class="row">
    <div class="col-sm-12 text-center p-4">
      <h2>Welcome to Bakery Heaven</h2>
    </div>
  </div>

  <!-- Featured Images -->
  <div class="row p-3 text-center">
    <div class="col-sm-4">
      <img src="images/croissant.gif" class="img-fluid" alt="Croissant">
    </div>
    <div class="col-sm-4">
      <img src="images/heaven.gif" class="img-fluid" alt="Heaven Bakery">
    </div>
    <div class="col-sm-4">
      <img src="images/cakess.gif" class="img-fluid" alt="Cakes">
    </div>
  </div>
</div>

<!-- Eid Offers -->
<div class="container-fluid bg-white text-dark p-4">
  <div class="row">
    <div class="col-sm-6">
      <h2>Special Eid Offers 🎉</h2>
      <h4>
        Offer: Buy One Get One Free (BOGO) on all pastries and sweets.<br>
        Duration: June 25 - June 30<br>
        Special Items: Biscuits and festive pastries.<br>
        Location: Bake Heaven Bakery
      </h4>
    </div>
    <div class="col-sm-6">
      <img src="https://thumbs.dreamstime.com/b/advertising-poster-design-eid-special-offer-text-crescent-moon-stars-beige-moroccan-pattern-advertising-poster-design-246364295.jpg" 
           class="img-fluid" alt="Eid Offer">
    </div>
  </div>
</div>

<!-- Best Sellers -->
<div class="container-fluid">
  <div class="row">
    <div class="col-sm-12 text-center p-4">
      <h2>Best Sellers</h2>
    </div>
  </div>
  <div class="row text-center">
    <div class="col-sm-4">
      <img src="https://www.31daily.com/wp-content/uploads/2021/02/Oreo-Brownies-6-1-of-1-Horinzontal-scaled.jpg" 
           class="img-fluid" alt="Oreo Brownies">
    </div>
    <div class="col-sm-4">
      <img src="https://i.pinimg.com/736x/23/37/61/233761a79d61d5f4c36b2229eef33f62.jpg" 
           class="img-fluid" alt="Cookies">
    </div>
    <div class="col-sm-4">
      <img src="https://www.simplyrecipes.com/thmb/nHiUfRfn_ueVG3PwONYSF5SIous=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/Simply-Recipes-Rainbow-Layer-Cake-Lead-6-873233f5124b4c5a8ab045f65476aa9d.jpg" 
           class="img-fluid" alt="Rainbow Cake">
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <p>All rights are reserved &copy; Bakery Heaven</p>
</footer>

<!-- Bootstrap JS (optional for dropdowns, modals, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

