<?php

@include 'config.php';

if(isset($_POST['submit'])){

    // 1. Grab the data from the form
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];

    // 2. Secure PDO Check: Does this email already exist?
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);

    if($stmt->rowCount() > 0){
        $message[] = 'user already exist!';
    } else {
        // 3. Check if passwords match
        if($pass != $cpass){
            $message[] = 'confirm password not matched!';
        } else {
            // --- THE NEW VAULT LOCK ---
            // We hash the password using the default, ultra-secure PHP algorithm (Bcrypt)
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            
            // 4. Secure PDO Insert: Save the new user with their hashed password!
            // (Assuming new registrations are standard 'user' types)
            $insert_stmt = $conn->prepare("INSERT INTO users (name, email, password, user_type) VALUES (:name, :email, :password, 'user')");
            $insert_stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            $message[] = 'registered successfully!';
            header('location:login.php');
            exit();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
   
<section class="form-container">

   <form action="" method="post">
      <h3>register now</h3>
      <input type="text" name="name" class="box" placeholder="Enter your username" required>
      <input type="email" name="email" class="box" placeholder="Enter your email" required>
      <input type="password" name="pass" class="box" placeholder="Enter your password" required>
      <input type="password" name="cpass" class="box" placeholder="Confirm your password" required>
      <input type="submit" class="btn" name="submit" value="Register Now">
      <p>Already have an account? <a href="login.php">Login now!</a></p>
   </form>

</section>

</body>
</html>