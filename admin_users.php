<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

$message = [];

// --- T-SQL: DELETE USER ---
if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   
   $del_stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
   $del_stmt->execute([':id' => $delete_id]);
   
   header('location:admin_users.php');
   exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin - Registered Users</title>

   
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="users">

   <h1 class="title">Registered Users</h1>

   <div class="box-container">
      <?php
         // --- T-SQL: FETCH ONLY USERS (Exclude Admin & Agents) ---
         $stmt = $conn->prepare("SELECT id, name, email, user_type, created_at, ic_number, assigned_agent_id FROM users WHERE user_type = 'user' ORDER BY id DESC");
         $stmt->execute();
         $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

         if(count($users) > 0){
            foreach($users as $fetch_users){
               // Format datetime output cleanly
               $formatted_date = date("d-m-Y H:i:s", strtotime($fetch_users['created_at']));
      ?>
      <div class="user-box">
         <p>User ID : <span><?php echo htmlspecialchars($fetch_users['id']); ?></span></p>
         <p>Username : <span><?php echo htmlspecialchars($fetch_users['name']); ?></span></p>
         <p>Email : <span><?php echo htmlspecialchars($fetch_users['email']); ?></span></p>
         <p>IC Number : <span><?php echo htmlspecialchars($fetch_users['ic_number']); ?></span></p>
         <p>Assigned Agent ID : <span><?php echo htmlspecialchars($fetch_users['assigned_agent_id'] ?? 'None'); ?></span></p>
         <p>Registered On : <span><?php echo $formatted_date; ?></span></p>
         
         <a href="admin_users.php?delete=<?php echo $fetch_users['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?');" class="delete-btn">Delete Account</a>
      </div>
      <?php
            }
         } else {
            echo '<p class="empty">No standard users registered yet!</p>';
         }
      ?>
   </div>

</section>
<script src="js/admin_script.js"></script>

</body>
</html>