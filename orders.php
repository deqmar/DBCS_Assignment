<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
  header('location:login.php');
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Policy Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php @include 'header.php'; ?>

    <section class="heading">
        <h3>Your Policy Orders</h3>
        <p> <a href="home.php">Home</a> / Orders </p>
    </section>

    <section class="products">
        <?php
        try {
            $select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC");
            $select_orders->bindParam(':user_id', $user_id);
            $select_orders->execute();
            $order_items = $select_orders->fetchAll(PDO::FETCH_ASSOC);

            if (count($order_items) > 0) {
        ?>
        <div class="box-container">
            <?php
                foreach ($order_items as $fetch_orders) {
            ?>
            <div class="box relative-box">
                <div class="order-status-badge">
                    <?php echo $fetch_orders['payment_status']; ?>
                </div>

                <img src="uploaded_img/<?php echo $fetch_orders['image']; ?>" alt="" class="image">
                <div class="name"><?php echo $fetch_orders['product_name']; ?></div>
                <div class="price">RM<?php echo number_format($fetch_orders['product_price'], 2); ?></div>
            </div>
            <?php
                }
            ?>
        </div>
        <?php
            } else {
                echo '
                <div class="empty-cart-container">
                    <p class="empty-cart-msg">You have no active orders.</p>
                    <a href="shop.php" class="option-btn back-btn">Browse Plans</a>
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