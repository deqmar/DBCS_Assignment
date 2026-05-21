<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>about</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- custom admin css file link  -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <?php @include 'header.php'; ?>

    <section class="heading">
        <h3>about us</h3>
        <p> <a href="home.php">Home</a> / About Us</p>
    </section>

    <section class="about">

        <!-- Box 1: Text Left, Image Right (Why Choose Us) -->
        <div class="flex">
            <div class="content">
                <h3>why choose us?</h3>
                <p>We prioritize your peace of mind with comprehensive coverage, fast and hassle-free claims processing,
                    and dedicated customer support. With our trusted expertise and personalized solutions, we ensure
                    that you and your loved ones are always protected when it matters most.</p>
            </div>
            <div class="image">
                <img src="images/about-bg3.jpg" alt="Why choose us">
            </div>
        </div>

        <!-- Box 2: Image Left, Text Right (What we provide) -->
        <div class="flex">
            <div class="image">
                <img src="images/about-bg.jpg" alt="What we provide">
            </div>
            <div class="content">
                <h3>what we provide?</h3>
                <p>We provide comprehensive insurance solutions tailored to your needs, including auto, home, health,
                    and life coverage. Our services include fast and hassle-free claims processing, expert guidance, and
                    24/7 customer support to ensure you have the protection and peace of mind you deserve.</p>
            </div>
        </div>

        <!-- Box 3: Text Left, Image Right (Who are we) -->
        <div class="flex">
            <div class="content">
                <h3>who are we?</h3>
                <p>We are a trusted insurance provider committed to delivering reliable coverage, seamless claims
                    processing, and exceptional customer service. With years of industry expertise, we prioritize your
                    security and peace of mind, offering tailored insurance solutions to protect what matters most to
                    you.</p>
            </div>
            <div class="image">
                <img src="images/about-bg2.jpg" alt="Who are we">
            </div>
        </div>

    </section>

    < 

        <script src="js/script.js"></script>

</body>

</html>