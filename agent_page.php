<?php
@include 'config.php';
session_start();

$agent_id = $_SESSION['agent_id'];

if (!isset($agent_id)) {
    header('location:login.php');
    exit();
}

try {
    // 1. Total Completed Payments (Retained from previous layout)
    $stmt = $conn->prepare("
        SELECT ISNULL(SUM(o.price), 0) AS total 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE u.assigned_agent_id = :agent AND o.payment_status = 'completed'
    ");
    $stmt->execute([':agent' => $agent_id]);
    $total_completes = $stmt->fetchColumn();

    // 2. Total of Products (Counts all available items in the products table)
    $stmt = $conn->prepare("SELECT COUNT(*) FROM product");
    $stmt->execute();
    $total_product = $stmt->fetchColumn();

    // 3. Total Assigned Clients (Counts clients dedicated to this specific agent)
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE user_type = 'user' AND assigned_agent_id = :agent");
    $stmt->execute([':agent' => $agent_id]);
    $total_assigned_clients = $stmt->fetchColumn();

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
    
    <link rel="stylesheet" href="css/style.css"> </head>
<body>

    <?php @include 'agent_header.php'; ?>

    <section class="products" style="min-height: 90vh;">

        <h1 class="title">Agent Dashboard</h1>

        <div class="box-container">

            <div class="box" style="padding: 4rem 2rem;">
                <h3 style="font-size: 3.5rem; color: var(--primary-navy); font-weight:800; margin-bottom: 1rem;">
                    RM<?php echo number_format($total_completes, 2); ?>
                </h3>
                <p style="font-size: 1.6rem; color: var(--text-light); text-transform: uppercase; font-weight:600;">Completed Payments</p>
            </div>

            <div class="box" style="padding: 4rem 2rem;">
                <h3 style="font-size: 4rem; color: var(--accent-amber); font-weight:800; margin-bottom: 1rem;">
                    <?php echo $total_product; ?>
                </h3>
                <p style="font-size: 1.6rem; color: var(--text-light); text-transform: uppercase; font-weight:600;">Total of Product</p>
            </div>

            <div class="box" style="padding: 4rem 2rem;">
                <h3 style="font-size: 4rem; color: var(--text-dark); font-weight:800; margin-bottom: 1rem;">
                    <?php echo $total_assigned_clients; ?>
                </h3>
                <p style="font-size: 1.6rem; color: var(--text-light); text-transform: uppercase; font-weight:600;">Total Assigned Client</p>
            </div>

        </div>

    </section>

    <script src="js/admin_script.js"></script>

</body>
</html>