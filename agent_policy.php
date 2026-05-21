<?php

@include 'config.php';

session_start();

$agent_id = $_SESSION['agent_id'];

if (!isset($agent_id)) {
    header('location:login.php');
    exit();
}

if (isset($_POST['add_product'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $details = $_POST['details'];
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folter = 'uploaded_img/' . $image;

    // Secure PDO Check if product name exists
    $stmt = $conn->prepare("SELECT name FROM products WHERE name = :name");
    $stmt->execute([':name' => $name]);

    if ($stmt->rowCount() > 0) {
        $message[] = 'product name already exist!';
    } else {
        // Secure PDO Insert
        $insert_stmt = $conn->prepare("INSERT INTO products (name, details, price, image) VALUES (:name, :details, :price, :image)");
        $insert_success = $insert_stmt->execute([
            ':name' => $name,
            ':details' => $details,
            ':price' => $price,
            ':image' => $image
        ]);

        if ($insert_success) {
            if ($image_size > 2000000) {
                $message[] = 'image size is too large!';
            } else {
                move_uploaded_file($image_tmp_name, $image_folter);
                $message[] = 'product added successfully!';
            }
        }
    }
}

if (isset($_GET['delete'])) {

    $delete_id = $_GET['delete'];
    
    // Secure PDO Delete
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = :id");
    $stmt->execute([':id' => $delete_id]);
    $fetch_delete_image = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($fetch_delete_image) {
        unlink('uploaded_img/' . $fetch_delete_image['image']);
    }

    $del_stmt1 = $conn->prepare("DELETE FROM products WHERE id = :id");
    $del_stmt1->execute([':id' => $delete_id]);
    
    $del_stmt2 = $conn->prepare("DELETE FROM cart WHERE pid = :id");
    $del_stmt2->execute([':id' => $delete_id]);
    
    header('location:agent_policy.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>products</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="css/admin_style.css">

</head>

<body>

    <?php @include 'agent_header.php'; ?>

    <section class="add-products">

        <form action="" method="POST" enctype="multipart/form-data">
            <h3>add new product</h3>
            <input type="text" class="box" required placeholder="enter product name" name="name">
            <input type="number" min="0" class="box" required placeholder="enter product price" name="price">
            <textarea name="details" class="box" required placeholder="enter product details" cols="30"
                rows="10"></textarea>
            <input type="file" accept="image/jpg, image/jpeg, image/png" required class="box" name="image">
            <input type="submit" value="add product" name="add_product" class="btn">
        </form>

    </section>

    <section class="show-products">

        <div class="box-container">

            <?php
            // Secure PDO Select All (THIS IS WHAT WAS CRASHING ON LINE 97!)
            $stmt = $conn->prepare("SELECT * FROM product");
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($products) > 0) {
                foreach ($products as $fetch_products) {
                    ?>
                    <div class="box">
                        <div class="price">RM<?php echo htmlspecialchars($fetch_products['price']); ?>/-</div>
                        <img class="image" src="uploaded_img/<?php echo htmlspecialchars($fetch_products['image']); ?>" alt="">
                        <div class="name"><?php echo htmlspecialchars($fetch_products['name']); ?></div>
                        <div class="details"><?php echo htmlspecialchars($fetch_products['details']); ?></div>
                        <a href="admin_update_product.php?update=<?php echo $fetch_products['id']; ?>"
                            class="option-btn">update</a>
                        <a href="agent_policy.php?delete=<?php echo $fetch_products['id']; ?>" class="delete-btn"
                            onclick="return confirm('delete this product?');">delete</a>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty">no products added yet!</p>';
            }
            ?>
        </div>

    </section>

    <script src="js/admin_script.js"></script>

</body>

</html>