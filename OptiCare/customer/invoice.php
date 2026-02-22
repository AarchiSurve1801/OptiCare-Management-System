<div class="card">

<h2 style="text-align:center;">OPTICARE BILLING INVOICE</h2>
<hr><br>

<p><b>Invoice ID:</b> #<?php echo $row['id']; ?></p>
<p><b>Date:</b> <?php echo date("d-m-Y"); ?></p>

<br>

<table width="100%" border="1" cellpadding="10">
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>

<tr>
<td><?php echo $row['name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>₹<?php echo $row['total']; ?></td>
</tr>
</table>

<br>
<h3 style="text-align:right;">
Grand Total: ₹<?php echo $row['total']; ?>
</h3>

<p style="text-align:center;">Thank you for choosing OptiCare</p>

</div>