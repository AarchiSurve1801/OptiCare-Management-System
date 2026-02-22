<?php
session_start();
include "../includes/db.php";

$p=$conn->query("SELECT COUNT(*) t FROM products")->fetch_assoc()['t'];
$o=$conn->query("SELECT COUNT(*) t FROM orders")->fetch_assoc()['t'];
$f=$conn->query("SELECT COUNT(*) t FROM feedback")->fetch_assoc()['t'];
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="sidebar">
<h2>OptiCare Admin</h2>
<a href="dashboard.php">Dashboard</a>
<a href="add_product.php">Add Product</a>
<a href="payments.php">Payments</a>
<a href="feedbacks.php">Feedback</a>
<a href="../logout.php">Logout</a>
</div>

<div class="main">

<h2>Admin Dashboard</h2>

<div class="grid">

<div class="card">
<h3>Total Products</h3>
<h1><?php echo $p; ?></h1>
</div>

<div class="card">
<h3>Total Orders</h3>
<h1><?php echo $o; ?></h1>
</div>

<div class="card">
<h3>Total Feedback</h3>
<h1><?php echo $f; ?></h1>
</div>

</div>

</div>