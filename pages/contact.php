<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>

    <link rel="stylesheet" href="shop_style.css">
    <style>
        #hero {
            background-image: url("../images/cont.jpg");
            height: 90vh;
            width: 100%;
            background-size: cover;
            background-position: center;
            padding: 0 80px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            margin-bottom: 100px;
        }
        #hero h1 {
            padding: 10px;
            font-size: 45px;
            font-weight: bold;
            color: #ac5930;
        }
        #contact-details {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
        }
        #contact-details .details, 
        #contact-details .container {
            width: 45%;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            border-radius: 10px;
        }
        #contact-details .details h2,
        #contact-details .container h2 {
            font-size: 24px;
            margin-bottom: 15px;
        }
        #contact-details .details li {
            list-style: none;
            display: flex;
            align-items: center;
            padding: 8px 0;
        }
        #contact-details .details li i {
            font-size: 20px;
            margin-right: 12px;
        }
        form label {
            display: block;
            margin-bottom: 5px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        textarea {
            height: 80px;
        }
        input[type="submit"] {
            background-color: rgb(5, 101, 244);
            color: white;
            cursor: pointer;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<header id="header">
    <a href="home.php" class="nav-logo">
        <img src="../images/l3.png" alt="Royal Butterfly">
    </a>
    <ul id="navbar">
        <li><a href="home.php">Home</a></li>
        <li><a href="shop.php">Shop</a></li>
        <li><a class="active" href="contact.php">Contact</a></li>
        <?php if (isset($_SESSION["email"])) { ?>
            <li><a href="customer_order.php">My Orders</a></li>
        <?php } ?>
        <li>
            <?php $count = isset($_SESSION["cart"]) ? count($_SESSION["cart"]) : 0; ?>
            <a href="mycart.php" class="cart-link">
                <i class="bi bi-cart3"></i>
                <?php if ($count > 0): ?>
                    <span class="cart-count"><?php echo $count; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <?php if (isset($_SESSION["email"])) { ?>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            <?php } else { ?>
                <a href="login.html"><i class="bi bi-person-fill"></i> Login</a>
            <?php } ?>
        </li>
    </ul>
</header>

<section id="hero">
    <h1>Contact Us</h1>
</section>

<section id="contact-details" class="section-p1">
    <div class="details">
        <span>GET IN TOUCH</span>
        <h2>Contact Us</h2>
        <ul>
            <li><i class="bi bi-geo-alt"></i><p>Thimi, Bhaktapur</p></li>
            <li><i class="bi bi-envelope"></i><p>shop@us.com</p></li>
            <li><i class="bi bi-telephone"></i><p>01-6631245, 01-6632154</p></li>
        </ul>
    </div>

    <div class="container">
        <span>LEAVE A MESSAGE</span>
        <h2>We love to hear from you</h2>
        <form action="contact-submit.php" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" 
                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" required>

            <label for="subject">Subject:</label>
            <input type="text" id="subject" name="subject" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea>

            <input type="submit" value="Submit">
        </form>
    </div>
</section>

<footer class="footer" style="margin-top: 200px;">
    <div class="container">
        <p>&copy; 2024. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
