<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin - Dashboard</title>

   
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="dashboard">

   <h1 class="title">System Dashboard</h1>

   <div class="box-container">

      <div class="dash-box">
         <?php
            // T-SQL: Calculate total income from completed orders
            $income_stmt = $conn->prepare("SELECT SUM(price) AS total_income FROM orders WHERE payment_status = 'completed'");
            $income_stmt->execute();
            $income_result = $income_stmt->fetch(PDO::FETCH_ASSOC);
            $total_income = $income_result['total_income'] ?? 0; 
         ?>
         <h3>RM<?php echo number_format($total_income, 2); ?></h3>
         <p>Total Income</p>
      </div>

      <div class="dash-box">
         <?php
            // T-SQL: Count total rows in orders table
            $orders_stmt = $conn->prepare("SELECT COUNT(id) AS total_orders FROM orders");
            $orders_stmt->execute();
            $total_orders = $orders_stmt->fetch(PDO::FETCH_ASSOC)['total_orders'] ?? 0;
         ?>
         <h3><?php echo $total_orders; ?></h3>
         <p>Total Orders</p>
      </div>

      <div class="dash-box">
         <?php
            // T-SQL: Count total rows in products table
            $product_stmt = $conn->prepare("SELECT COUNT(id) AS total_product FROM product");
            $product_stmt->execute();
            $total_product = $product_stmt->fetch(PDO::FETCH_ASSOC)['total_product'] ?? 0;
         ?>
         <h3><?php echo $total_product; ?></h3>
         <p>Total Policy Products</p>
      </div>

      <div class="dash-box">
         <?php
            // T-SQL: Count users where user_type is 'user'
            $users_stmt = $conn->prepare("SELECT COUNT(id) AS total_users FROM users WHERE user_type = 'user'");
            $users_stmt->execute();
            $total_users = $users_stmt->fetch(PDO::FETCH_ASSOC)['total_users'] ?? 0;
         ?>
         <h3><?php echo $total_users; ?></h3>
         <p>Registered Users</p>
      </div>

      <div class="dash-box">
         <?php
            // T-SQL: Count users where user_type is 'agent'
            $agents_stmt = $conn->prepare("SELECT COUNT(id) AS total_agents FROM users WHERE user_type = 'agent'");
            $agents_stmt->execute();
            $total_agents = $agents_stmt->fetch(PDO::FETCH_ASSOC)['total_agents'] ?? 0;
         ?>
         <h3><?php echo $total_agents; ?></h3>
         <p>Active Agents</p>
      </div>

   </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>