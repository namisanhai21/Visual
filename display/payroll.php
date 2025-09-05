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
            <h4 class="">Employee Payslip</h4>
        </div>
        <div class="card-body">

             <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $name = $_POST['name'];
                $totwork = $_POST['days'];
                $totdaily= $_POST['daily'];
                $cash = $_POST['cash'];

                $gross_pay = $totwork * $totdaily;
                $tax = $gross_pay * 0.02;
                $sss = $gross_pay * 0.015;
                $pagibig = 50;

                $totdec = $tax + $sss + $pagibig + $cash;
                $net= $gross_pay - $totdec;

            }else{
                echo "<div class='text-danger'>No data submitted.</div>";
                exit; 

            }

         ?>
           
            <ul class="list-group">
                <li class="list-group-item"><strong>Employee Name:</strong> <?php echo $name; ?> </li>
                <li class="list-group-item"><strong>Total days of work:</strong> <?php echo $totwork; ?> </li>
                <li class="list-group-item"><strong>Daily rate ₱:</strong><?php echo "₱", number_format ($totdaily, );?> </li>
                <hr>
                <li class="list-group-item"><strong>Gross pay ₱:</strong> <?php echo "₱", number_format ($gross_pay);?> </li>
                <li class="list-group-item"><strong>Tax (2%):</strong><?php echo "₱", number_format ($tax);?> </li>
                <li class="list-group-item"><strong>SSS (1.5%):</strong> <?php echo "₱", number_format ($tax);?> </li>
                <li class="list-group-item"><strong>Pag-ibig ₱50.00:</strong> <?php echo "₱", number_format ($pagibig);?>  </li>
                <li class="list-group-item"><strong>Cash Advance:</strong> <?php echo "₱", number_format ($cash, 2);?>  </li>
                <hr>
                <li class="list-group-item"><strong>Total Deductions:</strong> <?php echo "₱", number_format ($totdec, 2);?> </li>
                <li class="list-group-item" style = "color: #228822; font-size: 20px; border: 0;">Net Pay:<?php echo "₱", number_format ($net, 2);?> </li>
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