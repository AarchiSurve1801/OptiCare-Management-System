<?php
session_start();
include "../includes/db.php";

$result = $conn->query("
SELECT feedback.*, users.name
FROM feedback
JOIN users ON feedback.user_id = users.id
");
?>

<h2>Customer Feedback</h2>

<?php while($row = $result->fetch_assoc()){ ?>

<div style="border:1px solid #ccc; margin:10px; padding:10px;">
<b><?php echo $row['name']; ?></b><br>
<?php echo $row['message']; ?>
</div>

<?php } ?>