<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

$message = [];

// --- T-SQL: ASSIGN / UNASSIGN AGENT ---
if (isset($_POST['assign_agent'])) {
    $user_id = $_POST['user_id'];
    $agent_id = $_POST['agent_id'];

    if ($agent_id === 'none') {
        // Unassign the agent (Set to NULL)
        $update_stmt = $conn->prepare("UPDATE users SET assigned_agent_id = NULL WHERE id = :user_id AND user_type = 'user'");
        $update_success = $update_stmt->execute([':user_id' => $user_id]);
        
        if ($update_success) {
            $message[] = 'Agent successfully unassigned from user!';
        } else {
            $message[] = 'Failed to unassign agent.';
        }
    } else {
        // Assign the selected agent
        $update_stmt = $conn->prepare("UPDATE users SET assigned_agent_id = :agent_id WHERE id = :user_id AND user_type = 'user'");
        $update_success = $update_stmt->execute([
            ':agent_id' => $agent_id,
            ':user_id'  => $user_id
        ]);
        
        if ($update_success) {
            $message[] = 'Agent successfully assigned to user!';
        } else {
            $message[] = 'Failed to assign agent.';
        }
    }
}

// Fetch all available agents to populate the dropdown options
$agent_stmt = $conn->prepare("SELECT id, name FROM users WHERE user_type = 'agent' ORDER BY name ASC");
$agent_stmt->execute();
$agents_list = $agent_stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin - Assign Agents</title>

   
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

<section class="assign-agent">

    <h1 class="title">Assign Agents to Users</h1>

    <div class="box-container">
        <?php
            // --- T-SQL: FETCH USERS WITH THEIR ASSIGNED AGENT NAMES (LEFT JOIN) ---
            $user_stmt = $conn->prepare("
                SELECT u.id, u.name, u.email, u.ic_number, u.assigned_agent_id, a.name AS agent_name 
                FROM users u 
                LEFT JOIN users a ON u.assigned_agent_id = a.id 
                WHERE u.user_type = 'user' 
                ORDER BY u.id DESC
            ");
            $user_stmt->execute();
            $users = $user_stmt->fetchAll(PDO::FETCH_ASSOC);

            if(count($users) > 0){
                foreach($users as $fetch_user){
        ?>
        <div class="assign-box">
            <p>User ID : <span><?php echo htmlspecialchars($fetch_user['id']); ?></span></p>
            <p>Name : <span><?php echo htmlspecialchars($fetch_user['name']); ?></span></p>
            <p>IC Number : <span><?php echo htmlspecialchars($fetch_user['ic_number']); ?></span></p>
            <p>Current Agent : 
                <span style="color: var(--accent-amber);">
                    <?php 
                        if ($fetch_user['assigned_agent_id']) {
                            echo htmlspecialchars($fetch_user['agent_name']) . " (ID: " . htmlspecialchars($fetch_user['assigned_agent_id']) . ")";
                        } else {
                            echo "None Assigned";
                        }
                    ?>
                </span>
            </p>
            
            <form action="" method="POST">
                <input type="hidden" name="user_id" value="<?php echo $fetch_user['id']; ?>">
                
                <select name="agent_id" required>
                    <option value="" disabled selected>Select an Agent</option>
                    <option value="none" style="color: red; font-weight: bold;">-- Unassign Current Agent --</option>
                    <?php 
                        if(count($agents_list) > 0){
                            foreach($agents_list as $agent){
                                // Pre-select the dropdown if it matches the user's current agent
                                $selected = ($fetch_user['assigned_agent_id'] == $agent['id']) ? 'selected' : '';
                                echo '<option value="'.$agent['id'].'" '.$selected.'>Agent: '.htmlspecialchars($agent['name']).' (ID: '.$agent['id'].')</option>';
                            }
                        }
                    ?>
                </select>
                
                <input type="submit" value="Update Agent" name="assign_agent" class="btn">
            </form>
        </div>
        <?php
                }
            } else {
                echo '<p class="empty">No standard users found!</p>';
            }
        ?>
    </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>