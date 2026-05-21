<?php
if (isset($message)) {
    foreach ($message as $message) {
        echo '
      <div class="message">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
    }
}
?>

<header class="header">

    <div class="flex">

        <a href="claim_page.php" class="logo"><span>Insurance<span>Agent<span>Panel</span></a>

        <nav class="navbar">
            <a href="agent_page.php">home</a>
            <a href="agent_policy.php">policy</a>
            <a href="agent_policyholder.php">policy holder</a>
            <a href="agent_clients.php">Clients</a>
        </nav>

        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="user-btn" class="fas fa-user"></div>
        </div>

        <div class="account-box">
            <p>username : <span><?php echo $_SESSION['agent_name']; ?></span></p>
            <p>email : <span><?php echo $_SESSION['agent_email']; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
            <div>new <a href="login.php">login</a> | <a href="register.php">register</a> </div>
        </div>

    </div>

</header>