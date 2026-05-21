<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
    exit();
}

$message = [];

// --- T-SQL: ADD POLICY PRODUCT ---
if (isset($_POST['add_product'])) {

    $product_name = trim($_POST['product_name']);
    $price = $_POST['price'];

    // 1. Check if product name exists using a T-SQL parameterized statement
    $stmt = $conn->prepare("SELECT product_name FROM product WHERE product_name = :product_name");
    $stmt->execute([':product_name' => $product_name]);

    if ($stmt->fetch()) {
        $message[] = 'Product name already exists!';
    } else {
        // 2. Secure T-SQL Insert using GETDATE() for created_at
        $insert_stmt = $conn->prepare("
            INSERT INTO product (product_name, price, created_at) 
            VALUES (:product_name, :price, GETDATE())
        ");
        
        $insert_success = $insert_stmt->execute([
            ':product_name' => $product_name,
            ':price' => $price
        ]);

        if ($insert_success) {
            $message[] = 'Product added successfully!';
        } else {
            $message[] = 'Failed to add product.';
        }
    }
}

// --- T-SQL: DELETE FUNCTIONALITY ---
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    $del_stmt = $conn->prepare("DELETE FROM product WHERE id = :id");
    $del_stmt->execute([':id' => $delete_id]);
    
    header('location:admin_products.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Products Control</title>

    
    <link rel="stylesheet" href="css/admin_style.css">
</head>

<body>

    <?php @include 'admin_header.php'; ?>

    <?php
    if(isset($message) && is_array($message) && !empty($message)){
       foreach($message as $msg){
          echo '<div class="message" onclick="this.remove();">'.htmlspecialchars($msg).'</div>';
       }
    }
    ?>

    <section class="products">

        <div class="add-products-container">
            <form action="" method="POST">
                <h3>Add New Policy</h3>
                <input type="text" class="add-box" required placeholder="Enter policy name" name="product_name">
                <input type="number" step="0.01" min="0" class="add-box" required placeholder="Enter policy price" name="price">
                <input type="submit" value="Add Policy" name="add_product" class="btn">
            </form>
        </div>

        <h1 class="title">Active Policies</h1>

        <div class="box-container">
            <?php
            $stmt = $conn->prepare("SELECT id, product_name, price, created_at FROM product ORDER BY id DESC");
            $stmt->execute();
            $product = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($product) > 0) {
                foreach ($product as $fetch_product) {
                    // Converts T-SQL timestamp string into Day-Month-Year Hours:Minutes:Seconds format
                    $formatted_date = date("d-m-Y H:i:s", strtotime($fetch_product['created_at']));
                    ?>
                    <div class="box">
                        <div class="price">RM<?php echo htmlspecialchars(number_format($fetch_product['price'], 2)); ?></div>
                        
                        <div class="name">
                            <?php echo htmlspecialchars($fetch_product['product_name']); ?>
                        </div>
                        
                        <div class="date">
                            Created: <?php echo $formatted_date; ?>
                        </div>
                        
                        <a href="admin_products.php?delete=<?php echo $fetch_product['id']; ?>" class="delete-btn"
                            onclick="return confirm('Delete this product?');">Delete</a>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty">No products added yet!</p>';
            }
            ?>
        </div>
    </section>

    <script src="js/admin_script.js"></script>

</body>
</html>