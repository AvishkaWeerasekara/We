<?php require_once("./inc/dbConfig.php") ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Bakery - Fresh Baked Goodness</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

    <div class="hero-section">
        <div class="hero-slider">
            <div class="slide active">
                <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1920&q=80"
                    alt="Fresh Bread" class="slide-image">
                <div class="slide-content">
                    <h1>Fresh Baked Daily</h1>
                    <p>Experience the warmth and aroma of freshly baked breads, pastries, and cakes made with love.</p>
                    <a href="Menu.html" class="cta-button">View Our Menu</a>
                </div>
            </div>
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=1920&q=80"
                    alt="Artisan Pastries" class="slide-image">
                <div class="slide-content">
                    <h1>Artisan Pastries</h1>
                    <p>Indulge in our handcrafted pastries made with traditional European techniques.</p>
                    <a href="Menu.html" class="cta-button">Order Now</a>
                </div>
            </div>
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1920&q=80"
                    alt="Special Occasions" class="slide-image">
                <div class="slide-content">
                    <h1>Special Occasions</h1>
                    <p>Make your celebrations memorable with our custom cakes and desserts.</p>
                    <a href="Contact.html" class="cta-button">Order Custom Cake</a>
                </div>
            </div>
        </div>
        <div class="slider-nav">
            <div class="slider-dot active"></div>
            <div class="slider-dot"></div>
            <div class="slider-dot"></div>
        </div>
    </div>

    <section class="features-section">
        <div class="section-title">
            <h2>Why Choose Sweet Bakery?</h2>
            <p>We take pride in delivering the finest baked goods with exceptional service</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bread-slice"></i>
                </div>
                <h3>Fresh Daily</h3>
                <p>All our products are baked fresh every morning using the finest ingredients</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h3>Quality Assured</h3>
                <p>We maintain the highest standards of quality in all our products</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Fast Delivery</h3>
                <p>Same day delivery available for orders placed before 2 PM</p>
            </div>
        </div>
    </section>

    <div class="product-list">


        <?php

        $SQL = "SELECT * FROM `products`";

        $result = $conn->query($SQL);

        while ($row = $result->fetch_assoc()) {
            // print_r($row);
        
            //TODO: ADD SESSION FOR USER ID
            echo "<div class='product-card'>
            <img class='product-image' src='" . $row['image_url'] . "' alt='Red Velvet Cake'>
            <div class='product-info'>
                <div class='product-header'>
                    <span class='product-title'>" . $row['product_name'] . "</span>
                    <span class='product-price'> " . $row['price'] . "LKR </span>
                </div>
                <p class='product-desc'>" . $row['description'] . "</p>
                <a href='cart.php?productId=" . $row['product_id'] . "&userId=1&new=new'><button class='add-to-cart'>Add to Cart</button></a>
            </div>
        </div>";


        }

        ?>

        <!-- <div class="product-card">
            <img class="product-image"
                src="https://images.unsplash.com/photo-1550617931-e17a7b70dce2?auto=format&fit=crop&w=500&q=80"
                alt="Red Velvet Cake">
            <div class="product-info">
                <div class="product-header">
                    <span class="product-title">Red Velvet Cake</span>
                    <span class="product-price">$28.99</span>
                </div>
                <p class="product-desc">Classic red velvet cake with cream cheese frosting.</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
        </div> -->

    </div>

    <div class="footer">
        <h2>Sweet Bakery</h2>
        <p>Crafting fresh, artisanal baked goods daily with the finest ingredients and traditional techniques.</p>
        <h2>Contact Info</h2>
        <p>123 Baker Street<br>Colombo District<br>Sri Lanka</p>
        <p>+94 77 123 4567</p>
        <p>info@sweetbakery.com</p>
        <h2>Quick Links</h2>
        <p><a href="Home.php">Home</a> • <a href="Menu.html">Menu</a> • <a href="About.html">About</a> • <a
                href="Contact.html">Contact</a> • <a href="Cart.php">Cart</a></p>
    </div>

    <script>
        // Hero Slider functionality
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.slider-dot');
        let currentSlide = 0;
        let isAnimating = false;
        let autoSlideInterval;

        function showSlide(index, direction = 1) {
            if (isAnimating) return;
            isAnimating = true;

            // Remove active class from current slide and dot
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');

            // Update current slide index
            currentSlide = index;

            // Add active class to new slide and dot
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');

            // Reset animation flag after transition
            setTimeout(() => {
                isAnimating = false;
            }, 800);
        }

        // Navigation functions
        function nextSlide() {
            showSlide((currentSlide + 1) % slides.length, 1);
        }

        function prevSlide() {
            showSlide((currentSlide - 1 + slides.length) % slides.length, -1);
        }

        // Add click event to dots
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                if (index !== currentSlide) {
                    showSlide(index, index > currentSlide ? 1 : -1);
                    resetAutoSlide();
                }
            });
        });

        // Add keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                nextSlide();
                resetAutoSlide();
            } else if (e.key === 'ArrowLeft') {
                prevSlide();
                resetAutoSlide();
            }
        });

        // Auto slide functionality
        function startAutoSlide() {
            autoSlideInterval = setInterval(nextSlide, 6000);
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }

        // Initialize auto slide
        startAutoSlide();

        // Pause auto slide on hover
        const heroSection = document.querySelector('.hero-section');
        heroSection.addEventListener('mouseenter', () => clearInterval(autoSlideInterval));
        heroSection.addEventListener('mouseleave', startAutoSlide);

        // Add swipe functionality for touch devices
        let touchStartX = 0;
        let touchEndX = 0;

        heroSection.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
        });

        heroSection.addEventListener('touchmove', (e) => {
            touchEndX = e.touches[0].clientX;
        });

        heroSection.addEventListener('touchend', () => {
            const swipeDistance = touchEndX - touchStartX;
            if (Math.abs(swipeDistance) > 50) {
                if (swipeDistance > 0) {
                    prevSlide();
                } else {
                    nextSlide();
                }
                resetAutoSlide();
            }
        });
    </script>
</body>

</html>