<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
  header('location:login.php');
  exit();
}

// --- START RLS STICKY NOTE ---
try {
    $set_context = $conn->prepare("EXEC sp_set_session_context @key = N'UserId', @value = :uid");
    $set_context->execute([':uid' => $user_id]);
} catch (PDOException $e) {
    die("Security Context Error: " . $e->getMessage());
}
// --- END RLS STICKY NOTE ---

// Handle Add to Cart functionality
if (isset($_POST['add_to_cart'])) {
  $product_id = $_POST['product_id'];
  $product_name = $_POST['product_name'];
  $price = $_POST['price'];

  try {
      // Check if product is already in the cart for this user
      $check_cart = $conn->prepare("SELECT * FROM cart WHERE product_name = :name AND user_id = :user_id");
      $check_cart->bindParam(':name', $product_name);
      $check_cart->bindParam(':user_id', $user_id);
      $check_cart->execute();
      $cart_array = $check_cart->fetchAll(PDO::FETCH_ASSOC);

      if (count($cart_array) > 0) {
        $message[] = 'This insurance plan is already in your cart!';
      } else {
        // Insert into the newly created SSMS table
        $insert_cart = $conn->prepare("INSERT INTO cart (user_id, product_id, product_name, price) VALUES (:user_id, :pid, :name, :price)");
        $insert_cart->bindParam(':user_id', $user_id);
        $insert_cart->bindParam(':pid', $product_id);
        $insert_cart->bindParam(':name', $product_name);
        $insert_cart->bindParam(':price', $price);
        $insert_cart->execute();
        
        $message[] = 'Successfully added to cart!';
      }
  } catch (PDOException $e) {
      $message[] = 'Database Error: ' . $e->getMessage();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Insurance Policies</title>
    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php @include 'header.php'; ?>

    <section class="heading">
        <h3>Insurance Policies</h3>
        <p> <a href="home.php">Home</a> / Shop </p>
    </section>

    <section class="products">
        <div class="box-container">
         <?php
            $select_products = $conn->query("SELECT * FROM product");
            $products_array = $select_products->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($products_array) > 0) {
            foreach ($products_array as $fetch_products) {
                ?>
                <form action="" method="POST" class="box">
                <div class="price">RM<?php echo $fetch_products['price']; ?></div>
                <div class="name"><?php echo $fetch_products['product_name']; ?></div>

                <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
                <input type="hidden" name="product_name" value="<?php echo $fetch_products['product_name']; ?>">
                <input type="hidden" name="price" value="<?php echo $fetch_products['price']; ?>">

                <input type="submit" value="Add to cart!" name="add_to_cart" class="option-btn">
                </form>
                <?php
            }
            } else {
            echo '<p class="empty" style="text-align:center; font-size: 2rem;">No products added yet!</p>';
            }
            ?>
        </div>
    </section>

    
    <script src="js/script.js"></script>
</body>
</html>