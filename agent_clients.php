<?php
include 'config.php';
session_start();

$agent_id = $_SESSION['agent_id'];

if (!isset($agent_id)) {
  header('location:login.php');
  exit();
}

try {
    $conn->exec("EXECUTE AS USER = 'WebAppTester'");
    $set_context = $conn->prepare("EXEC sp_set_session_context @key = N'UserId', @value = :uid");
    $set_context->execute([':uid' => $agent_id]);

    $stmt = $conn->prepare("SELECT id, name, email, ic_number FROM users WHERE user_type = 'user'");
    $stmt->execute();
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Security/Database Error: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Client List</title>
   
   <link rel="stylesheet" href="css/style.css"> </head>
<body>

<?php include 'agent_header.php'; ?>

<section class="products" style="min-height: 90vh;">
   <h1 class="title"> Assigned Client Directory </h1>

   <div class="box-container">
      <?php if(count($clients) > 0): ?>
         <?php foreach ($clients as $client): ?>
         <div class="box" style="text-align: left; padding: 3rem;">
            <div style="font-size: 1.4rem; font-weight: 600; color: var(--accent-amber); margin-bottom: 1rem; text-transform: uppercase;">
                Client ID: #<?php echo htmlspecialchars($client['id']); ?>
            </div>
            <h3 class="name" style="margin-bottom: 1.5rem; text-align: left; font-size: 2.4rem;">
                <i class="fas fa-user" style="color: var(--primary-navy); margin-right: 1rem;"></i>
                <?php echo htmlspecialchars($client['name']); ?>
            </h3>
            <p style="font-size: 1.6rem; color: var(--text-dark); margin-bottom: 1rem; line-height: 1.5;">
                <i class="fas fa-envelope" style="color: var(--text-light); width: 2.5rem;"></i> 
                <strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?>
            </p>
            <p style="font-size: 1.6rem; color: var(--text-dark); line-height: 1.5;">
                <i class="fas fa-id-card" style="color: var(--text-light); width: 2.5rem;"></i> 
                <strong>IC Number:</strong> 
                <span style="color: #e74c3c; font-weight: 700; background: rgba(231,76,60,0.1); padding: 0.2rem 1rem; border-radius: 5px;">
                    <?php echo htmlspecialchars($client['ic_number']); ?>
                </span>
            </p>
         </div>
         <?php endforeach; ?>
      <?php else: ?>
         <div class="empty-cart-container" style="grid-column: 1 / -1;">
             <p class="empty-cart-msg">No clients assigned to your portfolio yet.</p>
         </div>
      <?php endif; ?>
   </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>