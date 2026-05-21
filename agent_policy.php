<?php

@include 'config.php';

session_start();

$agent_id = $_SESSION['agent_id'];

if (!isset($agent_id)) {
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
    <title>Available Products</title>

    
    <link rel="stylesheet" href="css/style.css"> </head>

<body>

    <?php @include 'agent_header.php'; ?>

    <section class="products">
        <h1 class="title">Policy Product List</h1>

        <div class="box-container">
            <?php
            $stmt = $conn->prepare("SELECT id, product_name, price, created_at FROM product ORDER BY created_at DESC");
            $stmt->execute();
            $product = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($product) > 0) {
                foreach ($product as $fetch_product) {
                    ?>
                    <div class="box">
                        <div class="name"><?php echo htmlspecialchars($fetch_product['product_name']); ?></div>
                        <div class="price">RM<?php echo htmlspecialchars(number_format($fetch_product['price'], 2)); ?></div>
                        <div style="font-size: 1.4rem; color: var(--text-light); margin-top: 1rem;">
                            Added: <?php echo htmlspecialchars(date('Y-m-d', strtotime($fetch_product['created_at']))); ?>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="empty-cart-container"><p class="empty-cart-msg">No products available yet!</p></div>';
            }
            ?>
        </div>
    </section>

    <script src="js/admin_script.js"></script>

</body>
</html>