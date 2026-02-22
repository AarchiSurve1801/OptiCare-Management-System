<?php
session_start();
include "../includes/db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

$user = $_SESSION['user'];

$product_id = $_GET['id'];

$product = $conn->query("SELECT * FROM products WHERE id=$product_id")->fetch_assoc();

if(isset($_POST['buy'])){

    $qty = $_POST['qty'];
    $total = $qty * $product['price'];

    $conn->query("INSERT INTO orders(user_id,product_id,quantity,total)
    VALUES('".$user['id']."','$product_id','$qty','$total')");

    header("Location: invoice.php");
}
?>

<h2>Buy Product</h2>

<h3><?php echo $product['name']; ?></h3>
<p>Price: ₹<?php echo $product['price']; ?></p>

<form method="POST">
Quantity:
<input type="number" name="qty" value="1" min="1"><br><br>

<button name="buy">Pay Now</button>
</form>