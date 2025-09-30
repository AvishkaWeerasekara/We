<?php require_once("./inc/dbConfig.php") ?>

<?php

if (isset($_GET['new'])) {
    echo "New Item Added to Cart";
    $SQL = "INSERT INTO `cart`( `product_id`, `userId`) VALUES (" . $_GET['productId'] . "," . $_GET['userId'] . ")";
    $conn->query($SQL);
}

if (isset($_GET['delete'])) {
    $SQL = "DELETE FROM `cart` WHERE id=" . $_GET['delete'];

    if ($conn->query($SQL) === TRUE) {
        // echo "Record deleted successfully";
    } else {
        // echo "Error deleting record: " . $conn->error;
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Sweet Bakery</title>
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

    <div class="cart-container">
        <h1>Your Cart</h1>
        <div class="cart-items">
            <!-- Demo Cart Item 1 -->

            <?php

            //TODO: ADD SESSION FOR USER ID
            $SQL = "SELECT * FROM `cart` INNER JOIN `products` ON cart.product_id=products.product_id Where cart.userId=1";

            $result = $conn->query($SQL);

            while ($row = $result->fetch_assoc()) {
                // print_r($row);
                echo "<div class='cart-item'>
                <img src='" . $row['image_url'] . "'
                    alt='" . $row['product_name'] . "' class='cart-item-image'>
                <div class='cart-item-details'>
                    <h3>" . $row['product_name'] . "</h3>
                    <p>" . $row['description'] . "</p>
                    <div class='cart-item-price'>LKR " . $row['price'] . "</div>
                </div>
                <!--<div class='cart-item-quantity'>
                    <button class='quantity-btn' onclick='changeQuantity(this, -1)'>-</button>
                    <span class='quantity'>3</span>
                    <button class='quantity-btn' onclick='changeQuantity(this, 1)'>+</button>
                </div>
                <div class='cart-item-total'>LKR " . ($row['price'] * 3) . "</div>-->
                <a href='Cart.php?delete=" . $row['id'] . "'><button class='remove-btn' name='remove' value='delete' onclick='removeItem(this)'>Remove</button></a>
            </div>";


            }

            ?>

            <!-- Demo Cart Item 3 -->
            <!-- <div class="cart-item">
                <img src="https://static.wixstatic.com/media/a2c360_49feabe3dc6840c2bcced8ba17c0604f~mv2.png"
                    alt="Chocolate Croissant" class="cart-item-image">
                <div class="cart-item-details">
                    <h3>Chocolate Croissant</h3>
                    <p>Flaky, buttery croissant filled with rich chocolate.</p>
                    <div class="cart-item-price">LKR 450</div>
                </div>
                <div class="cart-item-quantity">
                    <button class="quantity-btn" onclick="changeQuantity(this, -1)">-</button>
                    <span class="quantity">3</span>
                    <button class="quantity-btn" onclick="changeQuantity(this, 1)">+</button>
                </div>
                <div class="cart-item-total">LKR 1350</div>
                <button class="remove-btn" onclick="removeItem(this)">Remove</button>
            </div> -->
        </div>

        <div class="cart-summary">
            <div class="cart-total">
                <?php
                //TODO: ADD SESSION FOR USER ID
                $SQL = "SELECT SUM(price * quantity) as total FROM `cart` INNER JOIN `products` ON cart.product_id=products.product_id Where cart.userId=1";

                $result = $conn->query($SQL);
                $row = $result->fetch_assoc();
                ?>
                <span>Total: LKR <?php echo $row['total']; ?></span>
            </div>
            <button class="checkout-btn">Proceed to Checkout</button>
        </div>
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
        // function changeQuantity(button, change) {
        //     const quantitySpan = button.parentElement.querySelector('.quantity');
        //     let quantity = parseInt(quantitySpan.textContent);
        //     quantity += change;
        //     if (quantity < 1) quantity = 1;
        //     quantitySpan.textContent = quantity;

        //     // Update item total
        //     const price = parseInt(button.parentElement.previousElementSibling.querySelector('.cart-item-price').textContent.replace('LKR ', ''));
        //     const totalElement = button.parentElement.nextElementSibling;
        //     totalElement.textContent = 'LKR ' + (price * quantity);

        //     updateCartTotal();
        // }

        // function removeItem(button) {
        //     button.parentElement.remove();
        //     updateCartTotal();
        // }

        // function updateCartTotal() {
        //     const totals = document.querySelectorAll('.cart-item-total');
        //     let total = 0;
        //     totals.forEach(t => {
        //         total += parseInt(t.textContent.replace('LKR ', ''));
        //     });
        //     document.querySelector('.cart-total span').textContent = 'Total: LKR ' + total;
        //}
    </script>
</body>

</html>