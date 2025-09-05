<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Calcu</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Payroll Calculator</h4>
        </div>
        <div class="card-body">
            
            <form action="payroll.php" method="POST">
        
                <div class="">
                    <label for="Employee name" class="form-label">Employee name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter your Employee name" required>
                </div>

                <div class="">
                    <label for="" class="form-label">Total Days Of Work</label>
                    <input type="text" name="days" id="days" class="form-control" placeholder="Enter your Total Days Of Work" required>
                </div>

                <div class="">
                    <label for="" class="form-label">Daily Rate</label>
                   <input type="number" name="daily" id="daily" class="form-control" placeholder="Enter your Daily Rate" required>
                </div>

                <div class="">
                    <label for="" class="form-label">Cash Advance</label>
                    <input type="number" name="cash" id="cash" class="form-control" required>
                </div>
                </div>

                <div class="text-middle">
                    <button type="submit" class="btn btn-success">Generate Payslip</button>
                </div>
            </form>
        </div>
    </div>
</div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>