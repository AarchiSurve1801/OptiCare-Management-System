<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

$user=$_SESSION['user'];
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="nav">
<a href="dashboard.php">Home</a>
<a href="products.php">Products</a>
<a href="feedback.php">Feedback</a>
<a href="../logout.php">Logout</a>
</div>

<div class="container">

<div class="grid">

<div class="card">
<h2>Welcome <?php echo $user['name']; ?> 👋</h2>
<p>Explore optical products and manage purchases easily.</p>
</div>

<div class="card">
<h3>Your Portal</h3>
<p>Buy products, check invoices, and give feedback.</p>
</div>

</div>

</div>