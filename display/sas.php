<!DOCTYPE html>
<html>
<head>
    <title>Coffee Shop Order</title>
</head>
<body>

<h2>Coffee Shop</h2>

<form method="post">
    <label>Select Coffee Size:</label><br>
    <input type="radio" name="size" value="small" required> Small (₱50)<br>
    <input type="radio" name="size" value="medium"> Medium (₱80)<br>
    <input type="radio" name="size" value="large"> Large (₱140)<br><br>

    <label>Quantity:</label>
    <input type="number" name="quantity" min="1" required><br><br>

    <input type="submit" value="Place Order">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $size = $_POST['size'];
    $quantity = $_POST['quantity'];

    // Set price based on size
     if ($size == "small") {
         $price = 50;
    } else if ($size == "medium") {
        $price = 80;
    } else if ($size == "large") {
        $price = 140;
    }
    $total = $price * $quantity;
    if ($total >= 200) {
        $discount = $total * 0.10;
        $totalamount = $total - $discount;
        $discount_msg = "You get a 10% discount!";
    } else {
        $discount = 0;
        $totalamount = $total;
        echo "<div class='text-danger'>No discount.</div>";
        exit; 
    }

    // Output
    
    echo "<h3>Order Summary</h3>";
    echo "Coffee Size: " . ucfirst($size) . "<br>";
    echo "Quantity: $quantity<br>";
    echo "Total: ₱" . number_format($total, 2) . "<br>";
    echo "$discount_msg<br>";
    echo "Amount to Pay: ₱" . number_format($totalamount, 2);
}
?>
        <ul class="list-group">
                <li class="list-group-item"><strong>Order Summary:</strong> <?php echo  "<h3>Order Summary</h3>"; ?> </li>
                <li class="list-group-item"><strong>Total days of work:</strong> <?php echo "Coffee Size: " . ucfirst($size) . "<br>"; ?> </li>
                <li class="list-group-item"><strong>Daily rate ₱:</strong><?php echo "₱", number_format ($totdaily, );?> </li>
                <hr>
                <li class="list-group-item"><strong>Gross pay ₱:</strong> <?php echo "₱", number_format ($gross_pay);?> </li>
                <li class="list-group-item"><strong>Tax (2%):</strong><?php echo "₱", number_format ($tax);?> </li>
                <li class="list-group-item"><strong>SSS (1.5%):</strong> <?php echo "₱", number_format ($tax);?> </li>
                <li class="list-group-item"><strong>Pag-ibig ₱50.00:</strong> <?php echo "₱", number_format ($pagibig);?>  </li>
                <li class="list-group-item"><strong>Cash Advance:</strong> <?php echo "₱", number_format ($cash, 2);?>  </li>
                <hr>
                <li class="list-group-item"><strong>Total Deductions:</strong> <?php echo "₱", number_format ($totdec, 2);?> </li>
                <li class="list-group-item" style = "color: #882222ff; font-size: 20px; border: 0;">Net Pay:<?php echo "₱", number_format ($net, 2);?> </li>
        </ul>

</body>
</html>