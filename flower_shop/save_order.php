<?php
$connection = mysqli_connect("localhost", "root", "", "flower_shop");

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

$name = $_POST['name'];
$contact = $_POST['contact'];
$product = $_POST['product'];
$qty = $_POST['qty'];
$address = $_POST['address'];

$query = "INSERT INTO orders (customer_name, contact, product, quantity, address)
          VALUES ('$name', '$contact', '$product', '$qty', '$address')";

mysqli_query($connection, $query);
mysqli_close($connection);
?>
<!DOCTYPE html>
<html>
<head><title>Order Received</title></head>
<body>
<h2>Order Saved Successfully!</h2>
<a href="index.php">Go Back</a>
</body>
</html>
