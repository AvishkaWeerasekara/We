<?php require_once("./inc/dbConfig.php") ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Sweet Bakery</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <h1>Sweet Bakery</h1>
        </div>

        <ul class="nav-links">
            <li><a href="Home.php">Home</a></li>
            <li><a href="Menu.html">Menu</a></li>
            <li><a href="About.html">About</a></li>
            <li><a href="Contact.html">Contact</a></li>
            <li><a href="Cart.php">Cart</a></li>
        </ul>            
    </nav>

    <div class="intro-text">
        <h1>Our Menu</h1>
        <p>Discover our complete selection of freshly baked goods, from traditional breads to decadent desserts</p>
    </div>

    <div class="product-list">
        <?php

        $SQL = "SELECT * FROM `products`";

        $result = $conn->query($SQL);

        while ($row = $result->fetch_assoc()) {
            // print_r($row);

            echo "<div class='product-card'>
            <img class='product-image' src='". $row['image_url'] ."' alt='Red Velvet Cake'>
            <div class='product-info'>
                <div class='product-header'>
                    <span class='product-title'>". $row['product_name'] ."</span>
                    <span class='product-price'> ". $row['price'] ."LKR </span>
                </div>
                <p class='product-desc'>". $row['description'] ."</p>
                <button class='add-to-cart'>Add to Cart</button>
            </div>
        </div>";


        }

        ?>
    </div>

    <div class="footer">
        <h2>Sweet Bakery</h2>
        <p>Crafting fresh, artisanal baked goods daily with the finest ingredients and traditional techniques.</p>
        <h2>Contact Info</h2>
        <p>123 Baker Street<br>Colombo District<br>Sri Lanka</p>
        <p>+94 77 123 4567</p>
        <p>info@sweetbakery.com</p>
        <h2>Quick Links</h2>
        <p><a href="Home.php">Home</a> • <a href="Menu.html">Menu</a> • <a href="About.html">About</a> • <a href="Contact.html">Contact</a> • <a href="Cart.php">Cart</a></p>
    </div>
</body>
</html>