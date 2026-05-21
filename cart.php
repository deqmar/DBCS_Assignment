<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
  header('location:login.php');
  exit();
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    try {
        $delete_cart_item = $conn->prepare("DELETE FROM carts WHERE order_id = :order_id AND user_id = :user_id");
        $delete_cart_item->bindParam(':order_id', $delete_id);
        $delete_cart_item->bindParam(':user_id', $user_id);
        $delete_cart_item->execute();
        header('location:cart.php');
    } catch (PDOException $e) {
        echo 'Database Error: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php @include 'header.php'; ?>

    <section class="heading">
        <h3>Your Cart</h3>
        <p> <a href="home.php">Home</a> / Cart </p>
    </section>

    <section class="products">
        <?php
        $grand_total = 0;
        try {
            // Fetch items logic - Table is targeting 'carts'
            $select_cart = $conn->prepare("SELECT * FROM carts WHERE user_id = :user_id");
            $select_cart->bindParam(':user_id', $user_id);
            $select_cart->execute();
            $cart_items = $select_cart->fetchAll(PDO::FETCH_ASSOC);

            if (count($cart_items) > 0) {
        ?>
        <div class="box-container">
            <?php
                foreach ($cart_items as $fetch_carts) {
                    $grand_total += $fetch_carts['product_price'];
            ?>
            <div class="box">
                <a href="cart.php?delete=<?php echo $fetch_carts['order_id']; ?>" class="fas fa-times delete-btn" onclick="return confirm('Remove this from cart?');"></a>
                
                <img src="uploaded_img/<?php echo $fetch_carts['image']; ?>" alt="" class="image">
                <div class="name"><?php echo $fetch_carts['product_name']; ?></div>
                <div class="price">RM<?php echo $fetch_carts['product_price']; ?></div>
            </div>
            <?php
                }
            ?>
        </div>

        <div class="cart-total-container">
            <p class="total-text">
                Grand Total: <span>RM<?php echo number_format($grand_total, 2); ?></span>
            </p>
            <div class="flex-buttons">
                <a href="shop.php" class="option-btn back-btn">Continue Shopping</a>
                <a href="payment.php" class="option-btn">Pay Now</a>
            </div>
        </div>

        <?php
            } else {
                // Displays nicely centered message and a lone button to go back to shop
                echo '
                <div class="empty-cart-container">
                    <p class="empty-cart-msg">Your cart is empty</p>
                    <a href="shop.php" class="option-btn back-btn">Go To Shop</a>
                </div>';
            }
        } catch (PDOException $e) {
            echo 'Database Error: ' . $e->getMessage();
        }
        ?>
    </section>

    
    <script src="js/script.js"></script>
</body>
</html>