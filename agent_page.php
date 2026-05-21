<?php
@include 'config.php';
session_start();

$agent_id = $_SESSION['agent_id'];

if (!isset($agent_id)) {
    header('location:login.php');
    exit();
}

// -------------------------------------------------------------
// SECURE DATA FETCHING (Using SQL to do the math and filtering)
// -------------------------------------------------------------

try {
    // 1. Total Claim Requested (Sum of pending orders)
    $stmt = $conn->prepare("
        SELECT ISNULL(SUM(o.price), 0) AS total 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE u.assigned_agent_id = :agent AND o.payment_status = 'pending'
    ");
    $stmt->execute([':agent' => $agent_id]);
    $total_pendings = $stmt->fetchColumn();

    // 2. Completed Payments (Sum of completed orders)
    $stmt = $conn->prepare("
        SELECT ISNULL(SUM(o.price), 0) AS total 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE u.assigned_agent_id = :agent AND o.payment_status = 'completed'
    ");
    $stmt->execute([':agent' => $agent_id]);
    $total_completes = $stmt->fetchColumn();

    // 3. Total Claim Approved (Count of completed orders)
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total_count 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE u.assigned_agent_id = :agent AND o.payment_status = 'completed'
    ");
    $stmt->execute([':agent' => $agent_id]);
    $number_of_approved = $stmt->fetchColumn();

    // 4. Total Claim Pending (Count of pending orders)
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total_count 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE u.assigned_agent_id = :agent AND o.payment_status = 'pending'
    ");
    $stmt->execute([':agent' => $agent_id]);
    $number_of_pending = $stmt->fetchColumn();

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>

    <?php @include 'agent_header.php'; ?>

    <section class="dashboard">

        <h1 class="title">dashboard</h1>

        <div class="box-container">

            <div class="box">
                <h3>RM<?php echo number_format($total_pendings, 2); ?>/-</h3>
                <p>total claim requested</p>
            </div>

            <div class="box">
                <h3>RM<?php echo number_format($total_completes, 2); ?>/-</h3>
                <p>completed payments</p>
            </div>

            <div class="box">
                <h3><?php echo $number_of_approved; ?></h3>
                <p>total claim approved</p>
            </div>

            <div class="box">
                <h3><?php echo $number_of_pending; ?></h3>
                <p>total claim pending</p>
            </div>

        </div>

    </section>

    <script src="js/admin_script.js"></script>

</body>
</html>