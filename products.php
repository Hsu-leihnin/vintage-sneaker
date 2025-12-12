<?php

include 'database_con.php';

if(isset($_POST['submit'])) {
    $Product_id	= $_POST['id'];
    $Product_name = $_POST['name'];
    $Quantity = $_POST['quantity'];
    $Product_price = $_POST['price'];
    // handle uploaded image: save file to 'uploads' and store relative path in $Product_image
    $Product_image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $tmpName = $_FILES['image']['tmp_name'];
        $originalName = basename($_FILES['image']['name']);
        $ext = pathinfo($originalName, PATHINFO_EXTENSION);
        $safeName = uniqid('img_', true) . ($ext ? '.' . $ext : '');
        $destination = $uploadDir . '/' . $safeName;
        if (move_uploaded_file($tmpName, $destination)) {
            // store a web-relative path (adjust as needed for your setup)
            $Product_image = 'uploads/' . $safeName;
        } else {
            $Product_image = null;
        }
    }
    $Discount = $_POST['discount'];
   

    $sql = "INSERT INTO products (id, name, quantity, price, image, discount) 
            VALUES ('$Product_id', '$Product_name', '$Quantity','$Product_price','$Product_image','$Discount')";

    if(mysqli_query($conn, $sql)){
        echo "Product added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>
