<?php
// Error reporting is on so we can see any future bugs
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config.php';
session_start();


if (isset($_POST['submit'])) {

    $email = trim($_POST['email']);
    $pass = trim($_POST['pass']); 

    try {
        // Use 'dbo.users' instead of just 'users'
$stmt = $conn->prepare("SELECT * FROM dbo.users WHERE LOWER(email) = LOWER(:email)");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // --- THE HYBRID LOCK ---
            $is_valid_password = false;

            // 1. Try the new, highly secure Bcrypt vault first
            if (password_verify($pass, $row['password'])) {
                $is_valid_password = true;
            } 
            // 2. If that fails, check if it's an old MD5 password
            elseif (md5($pass) === $row['password']) {
                $is_valid_password = true;
            }

            // If either lock works, let them in!
            if ($is_valid_password) {
                // Route Admin
                if ($row['user_type'] == 'admin') {
                    $_SESSION['admin_name'] = $row['name'];
                    $_SESSION['admin_email'] = $row['email'];
                    $_SESSION['admin_id'] = $row['id'];
                    $_SESSION['agent_id'] = $row['id']; 
                    header('location:admin_page.php');
                    exit();
                } 
                // Route Agent
                elseif ($row['user_type'] == 'agent') {
                    $_SESSION['agent_name'] = $row['name'];
                    $_SESSION['agent_email'] = $row['email'];
                    $_SESSION['agent_id'] = $row['id'];
                    header('location:agent_page.php');
                    exit();
                } 
                // Route Normal User
                elseif ($row['user_type'] == 'user') {
                    $_SESSION['user_name'] = $row['name'];
                    $_SESSION['user_email'] = $row['email'];
                    $_SESSION['user_id'] = $row['id'];
                    header('location:home.php'); 
                    exit();
                }
            } else {
                $message[] = 'incorrect email or password!';
            }
        } else {
            $message[] = 'incorrect email or password!';
        }
    } catch (PDOException $e) {
        $message[] = "Database Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

<?php
// This part displays the red error messages if you type the wrong password
if (isset($message)) {
   foreach ($message as $msg) {
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

   <section class="form-container">

      <form action="" method="post">
         <h3>Login</h3>
         <input type="email" name="email" class="box" placeholder="Enter your email" required>
         <input type="password" name="pass" class="box" placeholder="Enter your password" required>
         <input type="submit" class="btn" name="submit" value="Login Now">
         <p>Don't have an account? <a href="register.php">Register Now!</a></p>
      </form>

   </section>

</body>
</html>