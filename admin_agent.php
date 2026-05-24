<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

$message = [];

// --- T-SQL: ADD NEW AGENT ---
if (isset($_POST['add_agent'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $ic_number = trim($_POST['ic_number']);
    
    // --- THE FIX: Scramble the password before it goes to the database ---
    $raw_password = $_POST['password']; 
    $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);

    // 1. Check if email already exists using a T-SQL parameterized statement
    $stmt = $conn->prepare("SELECT email FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);

    if ($stmt->fetch()) {
        $message[] = 'An account with this email already exists!';
    } else {
        // 2. Secure T-SQL Insert using GETDATE() for created_at and hardcoding 'agent' as user_type
        $insert_stmt = $conn->prepare("
            INSERT INTO users (name, email, password, user_type, created_at, ic_number, assigned_agent_id) 
            VALUES (:name, :email, :password, 'agent', GETDATE(), :ic_number, NULL)
        ");
        
        $insert_success = $insert_stmt->execute([
            ':name'      => $name,
            ':email'     => $email,
            // Pass the newly scrambled password to the database!
            ':password'  => $hashed_password, 
            ':ic_number' => $ic_number
        ]);

        if ($insert_success) {
            $message[] = 'New agent registered successfully!';
        } else {
            $message[] = 'Failed to register new agent.';
        }
    }
}

// --- T-SQL: DELETE AGENT ---
if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   
   // Extra safety check to ensure we only delete agents from this page
   $del_stmt = $conn->prepare("DELETE FROM users WHERE id = :id AND user_type = 'agent'");
   $del_stmt->execute([':id' => $delete_id]);
   
   header('location:admin_agent.php');
   exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin - Manage Agents</title>

   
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

<section class="agents">

    <div class="add-agent-container">
        <form action="" method="POST">
            <h3>Register New Agent</h3>
            <input type="text" class="add-box" required placeholder="Enter agent full name" name="name">
            <input type="email" class="add-box" required placeholder="Enter agent email address" name="email">
            <input type="text" class="add-box" required placeholder="Enter agent IC Number" name="ic_number">
            <input type="password" class="add-box" required placeholder="Enter temporary password" name="password">
            <input type="submit" value="Register Agent" name="add_agent" class="btn">
        </form>
    </div>

    <h1 class="title">Active Agents</h1>

    <div class="box-container">
        <?php
            // --- T-SQL: FETCH ONLY AGENTS ---
            $stmt = $conn->prepare("SELECT id, name, email, created_at, ic_number FROM users WHERE user_type = 'agent' ORDER BY id DESC");
            $stmt->execute();
            $agents = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if(count($agents) > 0){
                foreach($agents as $fetch_agent){
                    $formatted_date = date("d-m-Y H:i:s", strtotime($fetch_agent['created_at']));
        ?>
        <div class="agent-box">
            <p>Agent ID : <span><?php echo htmlspecialchars($fetch_agent['id']); ?></span></p>
            <p>Registered : <span><?php echo $formatted_date; ?></span></p>
            <p>Name : <span><?php echo htmlspecialchars($fetch_agent['name']); ?></span></p>
            <p>Email : <span><?php echo htmlspecialchars($fetch_agent['email']); ?></span></p>
            <p>IC Number : <span><?php echo htmlspecialchars($fetch_agent['ic_number']); ?></span></p>
            
            <a href="admin_agent.php?delete=<?php echo $fetch_agent['id']; ?>" onclick="return confirm('Are you sure you want to delete this agent?');" class="delete-btn">Remove Agent</a>
        </div>
        <?php
                }
            } else {
                echo '<p class="empty">No agents registered yet!</p>';
            }
        ?>
    </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>