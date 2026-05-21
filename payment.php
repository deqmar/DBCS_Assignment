<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
  header('location:login.php');
  exit();
}

// Handle the payment submission
if (isset($_POST['pay_now'])) {
    try {
        // 1. Fetch items from the cart
        $select_cart = $conn->prepare("SELECT * FROM carts WHERE user_id = :user_id");
        $select_cart->bindParam(':user_id', $user_id);
        $select_cart->execute();
        $cart_items = $select_cart->fetchAll(PDO::FETCH_ASSOC);

        if (count($cart_items) > 0) {
            // 2. Move each item to the orders table
            foreach ($cart_items as $item) {
                $insert_order = $conn->prepare("INSERT INTO orders (user_id, product_name, product_price, image, payment_status) VALUES (:user_id, :product_name, :product_price, :image, 'Completed')");
                $insert_order->bindParam(':user_id', $user_id);
                $insert_order->bindParam(':product_name', $item['product_name']);
                $insert_order->bindParam(':product_price', $item['product_price']);
                $insert_order->bindParam(':image', $item['image']);
                $insert_order->execute();
            }

            // 3. Clear the user's cart after successful payment
            $delete_cart = $conn->prepare("DELETE FROM carts WHERE user_id = :user_id");
            $delete_cart->bindParam(':user_id', $user_id);
            $delete_cart->execute();

            // 4. Redirect to the orders page
            header('location:orders.php');
            exit();
        }
    } catch (PDOException $e) {
        echo 'Database Error: ' . $e->getMessage();
    }
}

// Calculate total for display
$grand_total = 0;
try {
    $select_cart = $conn->prepare("SELECT * FROM carts WHERE user_id = :user_id");
    $select_cart->bindParam(':user_id', $user_id);
    $select_cart->execute();
    while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
        $grand_total += $fetch_cart['product_price'];
    }
} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php @include 'header.php'; ?>

    <section class="heading">
        <h3>Checkout</h3>
        <p> <a href="cart.php">Cart</a> / Payment </p>
    </section>

    <section class="form-container">
        <form action="" method="POST" class="payment-confirm-form">
            <h3>Payment Confirmation</h3>
            
            <p class="payment-total">
                Total Amount: <span>RM<?php echo number_format($grand_total, 2); ?></span>
            </p>

            <input type="submit" name="pay_now" value="Pay Now" class="btn btn-block">
            
            <p class="payment-cancel-container">
                <a href="cart.php" class="payment-cancel-btn">Cancel and return to cart</a>
            </p>
        </form>
    </section>

    
    <script src="js/script.js"></script>
</body>
</html>