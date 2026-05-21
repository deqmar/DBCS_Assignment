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

        <a href="agent_page.php" class="logo"><span>Agent </span><span>Panel</span></a>

        <nav class="navbar">
            <ul>
                <li><a href="agent_page.php">Home</a></li>
                <li><a href="agent_policy.php">Policy</a></li>
                <li><a href="agent_clients.php">Clients</a></li>
            </ul>
        </nav>

        <div class="header-profile">

            <div class="profile-info">
                <div class="info-item">username : <span class="uppercase-bold"><?php echo htmlspecialchars($_SESSION['agent_name']); ?></span></div>
                <div class="info-item">email : <span class="uppercase-bold"><?php echo htmlspecialchars($_SESSION['agent_email']); ?></span></div>
                <a href="logout.php" class="logout-link">logout</a>
            </div>

        </div>

    </div>

</header>