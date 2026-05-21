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

        <a href="home.php" class="logo"><span>Begin</span><span>Surance</span></a>

        <nav class="navbar">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="shop.php">Policy</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="orders.php">Your Policy</a></li>
            </ul>
        </nav>

        <div class="header-profile">

            <div class="profile-info">
                <div class="info-item">username : <span class="uppercase-bold"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span></div>
                <div class="info-item">email : <span class="uppercase-bold"><?php echo htmlspecialchars($_SESSION['user_email']); ?></span></div>
                <a href="logout.php" class="logout-link">logout</a>
            </div>

        </div>

    </div>

</header>