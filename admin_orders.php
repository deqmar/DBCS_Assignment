<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

$message = [];

// --- T-SQL: UPDATE PAYMENT STATUS ---
if(isset($_POST['update_order'])){
   $order_id = $_POST['order_id'];
   $update_payment = $_POST['update_payment'];
   
   $update_stmt = $conn->prepare("UPDATE orders SET payment_status = :payment_status WHERE id = :id");
   $update_success = $update_stmt->execute([
       ':payment_status' => $update_payment,
       ':id'             => $order_id
   ]);

   if($update_success){
       $message[] = 'Payment status has been updated!';
   } else {
       $message[] = 'Failed to update payment status.';
   }
}

// --- T-SQL: DELETE ORDER ---
if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   
   $del_stmt = $conn->prepare("DELETE FROM orders WHERE id = :id");
   $del_stmt->execute([':id' => $delete_id]);
   
   header('location:admin_orders.php');
   exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin - Placed Orders</title>

   
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<?php
if(isset($message) && is_array($message) && !empty($message)){
    foreach($message as $msg){
        echo '<div class="message header-message" onclick="this.remove();">'.htmlspecialchars($msg).'</div>';
    }
}
?>

<section class="placed-orders">

   <h1 class="title">Placed Orders</h1>

   <div class="box-container">

      <?php
      // --- T-SQL: FETCH ALL ORDERS ---
      $stmt = $conn->prepare("SELECT id, product_name, price, created_at, payment_status, user_id FROM orders ORDER BY id DESC");
      $stmt->execute();
      $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

      if(count($orders) > 0){
         foreach($orders as $fetch_orders){
            // Format datetime output cleanly
            $formatted_date = date("d-m-Y H:i:s", strtotime($fetch_orders['created_at']));
      ?>
      <div class="order-box">
         <p> User ID : <span><?php echo htmlspecialchars($fetch_orders['user_id']); ?></span> </p>
         <p> Placed On : <span><?php echo $formatted_date; ?></span> </p>
         <p> Policy Name : <span><?php echo htmlspecialchars($fetch_orders['product_name']); ?></span> </p>
         <p> Total Price : <span>RM<?php echo htmlspecialchars(number_format($fetch_orders['price'], 2)); ?></span> </p>
         <p> Payment Status : <span><?php echo htmlspecialchars($fetch_orders['payment_status']); ?></span> </p>
         
         <form action="" method="post">
            <input type="hidden" name="order_id" value="<?php echo $fetch_orders['id']; ?>">
            <a href="admin_orders.php?delete=<?php echo $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('Delete this order?');">Delete</a>
         </form>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">No orders placed yet!</p>';
      }
      ?>
   </div>
</section>

<script src="js/admin_script.js"></script>

</body>
</html>