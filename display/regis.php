<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Payslip</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="">Coffee Shop</h4>
        </div>
        <div class="card-body">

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
}
         ?>
            <ul class="list-group">
                <li class="list-group-item"><strong>Employee Name:</strong> <?php  echo "<h3>Order Summary</h3>"; ?> </li>
                <li class="list-group-item"><strong>Total days of work:</strong> <?php echo "Coffee Size: " . ucfirst($size) . "<br>"; ?> </li>
                <li class="list-group-item"><strong>Daily rate ₱:</strong><?php echo "Quantity: $quantity<br>";;?> </li>
                <hr>
                <li class="list-group-item"><strong>Gross pay ₱:</strong> <?php     echo "Total: ₱" . number_format($total, 2) . "<br>";?> </li>
                <li class="list-group-item"><strong>Tax (2%):</strong><?phpecho "$discount_msg<br>";?> </li>
             <li class="list-group-item" style = "color: #228822; font-size: 20px; border: 0;">Amount To Pay:<?php echo "Amount to Pay: ₱" . number_format($totalamount, 2);?> </li>
            </ul>
            
 
            <div class="" style = "text-align: center;">
            <a href="dis.php" class="btn btn-secondary">Back</a>
            <a href=""class="btn">Calculate Payslip</a>
          
            </div> 
        </div>
    </div>
</div>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>