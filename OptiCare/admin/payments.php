<?php
session_start();
include "../includes/db.php";

$result = $conn->query("
SELECT orders.*, users.name AS uname, products.name AS pname
FROM orders
JOIN users ON orders.user_id = users.id
JOIN products ON orders.product_id = products.id
");
?>

<h2>Payments</h2>

<?php while($row = $result->fetch_assoc()){ ?>

<div style="border:1px solid #ccc; margin:10px; padding:10px;">
User: <?php echo $row['uname']; ?><br>
Product: <?php echo $row['pname']; ?><br>
Total Paid: ₹<?php echo $row['total']; ?>
</div>

<?php } ?>