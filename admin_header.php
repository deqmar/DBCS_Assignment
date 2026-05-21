<?php
if (isset($message)) {
    foreach ($message as $msg) {
        echo '
      <div class="message header-message">
         <span>' . htmlspecialchars($msg) . '</span>
         <i class="fas fa-times message-close" onclick="this.parentElement.remove();"></i>
      </div>
      ';
    }
}
?>

<header class="header">

    <div class="flex">

        <a href="admin_page.php" class="logo"><span>Admin </span><span>Panel</span></a>

        <nav class="navbar">
            <ul>
                <li><a href="admin_page.php">Home</a></li>
                <li><a href="admin_products.php">Products</a></li>
                <li><a href="admin_orders.php">Orders</a></li>
                <li><a href="admin_users.php">Users</a></li>
                <li><a href="admin_agent.php">Agent</a></li>
                <li><a href="admin_assign_agent.php">Assign Agent</a></li>
            </ul>
        </nav>

        <div class="header-profile">
         
            <div class="profile-info">
                <div class="info-item">username : <span class="bold"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span></div>
                <div class="info-item">email : <span class="bold"><?php echo htmlspecialchars($_SESSION['admin_email']); ?></span></div>
                <a href="logout.php" class="logout-link">logout</a>
            </div>

        </div>

    </div>

</header>