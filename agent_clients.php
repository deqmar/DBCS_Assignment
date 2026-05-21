<?php
include 'config.php';
session_start();

$agent_id = $_SESSION['agent_id'];

if (!isset($agent_id)) {
  header('location:login.php');
  exit();
}

// --- START SECURITY VAULT ---
try {
    $conn->exec("EXECUTE AS USER = 'WebAppTester'");
    // 1. Pass the sticky note for RLS
    $set_context = $conn->prepare("EXEC sp_set_session_context @key = N'UserId', @value = :uid");
    $set_context->execute([':uid' => $agent_id]);

    // 2. Fetch the clients (SQL Server will automatically mask the IC Numbers!)
    $stmt = $conn->prepare("SELECT id, name, email, ic_number FROM users WHERE user_type = 'user'");
    $stmt->execute();
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Security/Database Error: " . $e->getMessage());
}
// --- END SECURITY VAULT ---

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Client List</title>
   <link rel="stylesheet" href="css/admin_style.css"> 
</head>
<body>

<?php 
// Include your top navigation bar so the menu works!
include 'agent_header.php'; 
?>

<section class="users">
   <h1 class="title"> Client Accounts </h1>

   <div class="box-container">
      <?php foreach ($clients as $client): ?>
      <div class="box">
         <p> User ID : <span><?php echo htmlspecialchars($client['id']); ?></span> </p>
         <p> Name : <span><?php echo htmlspecialchars($client['name']); ?></span> </p>
         <p> Email : <span><?php echo htmlspecialchars($client['email']); ?></span> </p>
         <p> IC Number : <span style="color: red; font-weight: bold;"><?php echo htmlspecialchars($client['ic_number']); ?></span> </p>
      </div>
      <?php endforeach; ?>
   </div>

</section>

</body>
</html>