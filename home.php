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
    // Pass the user's ID to SQL Server's hidden Session Context
    $set_context = $conn->prepare("EXEC sp_set_session_context @key = N'UserId', @value = :uid");
    $set_context->execute([':uid' => $user_id]);
} catch (PDOException $e) {
    die("Security Context Error: " . $e->getMessage());
}
// --- END RLS STICKY NOTE ---

if (isset($_POST['add_to_wishlist'])) {

  $product_id = $_POST['product_id'];
  $product_name = $_POST['product_name'];
  $product_price = $_POST['product_price'];
  $product_image = $_POST['product_image'];

  try {
      // 1. Check wishlist using secure PDO
      $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = :name AND user_id = :user_id");
      $check_wishlist->bindParam(':name', $product_name);
      $check_wishlist->bindParam(':user_id', $user_id);
      $check_wishlist->execute();
      $wishlist_array = $check_wishlist->fetchAll(PDO::FETCH_ASSOC);

      // 2. Check cart using secure PDO
      $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = :name AND user_id = :user_id");
      $check_cart->bindParam(':name', $product_name);
      $check_cart->bindParam(':user_id', $user_id);
      $check_cart->execute();
      $cart_array = $check_cart->fetchAll(PDO::FETCH_ASSOC);

      // 3. Count the arrays instead of using mysqli_num_rows
      if (count($wishlist_array) > 0) {
        $message[] = 'already added to wishlist';
      } elseif (count($cart_array) > 0) {
        $message[] = 'already added to cart';
      } else {
        // 4. Secure Insert Statement
        $insert_wishlist = $conn->prepare("INSERT INTO wishlist(user_id, pid, name, price, image) VALUES(:user_id, :pid, :name, :price, :image)");
        $insert_wishlist->bindParam(':user_id', $user_id);
        $insert_wishlist->bindParam(':pid', $product_id);
        $insert_wishlist->bindParam(':name', $product_name);
        $insert_wishlist->bindParam(':price', $product_price);
        $insert_wishlist->bindParam(':image', $product_image);
        $insert_wishlist->execute();
        
        $message[] = 'product added to wishlist';
      }
  } catch (PDOException $e) {
      $message[] = 'Database Error: ' . $e->getMessage();
  }
}

if (isset($_POST['add_to_cart'])) {

  $product_id = $_POST['product_id'];
  $product_name = $_POST['product_name'];
  $product_price = $_POST['product_price'];
  $product_image = $_POST['product_image'];
  
  // Quick safety check: if quantity isn't sent in the form, default it to 1
  $product_quantity = isset($_POST['product_quantity']) ? $_POST['product_quantity'] : 1; 

  try {
      // 1. Check cart using secure PDO
      $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = :name AND user_id = :user_id");
      $check_cart->bindParam(':name', $product_name);
      $check_cart->bindParam(':user_id', $user_id);
      $check_cart->execute();
      $cart_array = $check_cart->fetchAll(PDO::FETCH_ASSOC);

      if (count($cart_array) > 0) {
        $message[] = 'already added to cart';
      } else {
        // 2. Secure Insert Statement
        $insert_cart = $conn->prepare("INSERT INTO cart(user_id, pid, name, price, quantity, image) VALUES(:user_id, :pid, :name, :price, :quantity, :image)");
        $insert_cart->bindParam(':user_id', $user_id);
        $insert_cart->bindParam(':pid', $product_id);
        $insert_cart->bindParam(':name', $product_name);
        $insert_cart->bindParam(':price', $product_price);
        $insert_cart->bindParam(':quantity', $product_quantity);
        $insert_cart->bindParam(':image', $product_image);
        $insert_cart->execute();
        
        $message[] = 'product added to cart';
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
  <title>home</title>

  <!-- font awesome cdn link  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <!-- custom admin css file link  -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <!--slick slider stylesheet -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.9/slick.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.9/slick-theme.min.css" />
  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet" />
  <!-- slick slider -->
  <link rel="stylesheet" href="css/slick-theme.css" />
  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />

  

</head>

<body>

  <?php @include 'header.php'; ?>

  <section class="slider_section">
    <div class="hero-cards-container">
      
      <div class="detail_box">
        <h1>Health <br><span>Insurance</span></h1>
        <a href="shop.php"><span>Learn More!</span></a>
      </div>

      <div class="detail_box">
        <h1>Motor <br><span>Insurance</span></h1>
        <a href="shop.php"><span>Learn More!</span></a>
      </div>

      <div class="detail_box">
        <h1>Home <br><span>Insurance</span></h1>
        <a href="shop.php"><span>Learn More!</span></a>
      </div>

    </div>
  </section>



  <section class="products">

    <h1 class="title">INSURANCE PROVIDED</h1>

    <div class="box-container">

     <?php
      // Using PDO and querying the 'product' table (no 's')
      $select_products = $conn->query("SELECT TOP 6 * FROM product");
      $products_array = $select_products->fetchAll(PDO::FETCH_ASSOC);
      
      if (count($products_array) > 0) {
        foreach ($products_array as $fetch_products) {
          ?>
          <form action="" method="POST" class="box">
            <div class="price">RM<?php echo $fetch_products['price']; ?></div>
            <div class="name"><?php echo $fetch_products['product_name']; ?></div>

            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
            <input type="hidden" name="product_name" value="<?php echo $fetch_products['product_name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">

            <a href="checkout.php" class="option-btn">Learn More</a>
          </form>
          <?php
        }

      } else {
        echo '<p class="empty">no products added yet!</p>';
      }
      ?>

    </div>

    <div class="load-more-btn">
      <a href="shop.php" class="option-btn">Load More</a>
    </div>

  </section>




  

  <script src="js/script.js"></script>
  <!-- custom js -->
  <script src="js/custom.js"></script>
</body>

</html>