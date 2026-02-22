<div class="grid">

<?php while($row=$result->fetch_assoc()){ ?>

<div class="card">

<img src="../uploads/<?php echo $row['image']; ?>"
style="width:100%;height:180px;object-fit:cover;border-radius:8px;">

<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['description']; ?></p>
<h2>₹<?php echo $row['price']; ?></h2>

<a href="buy.php?id=<?php echo $row['id']; ?>">
<button>Buy Now</button>
</a>

</div>

<?php } ?>
</div>