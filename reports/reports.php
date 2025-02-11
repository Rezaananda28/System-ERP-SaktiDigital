<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../config/db.php';

// Initialize variables
$reportType = isset($_POST['report_type']) ? $_POST['report_type'] : '';
$startDate = isset($_POST['start_date']) ? $_POST['start_date'] : '';
$endDate = isset($_POST['end_date']) ? $_POST['end_date'] : '';
$data = [];

// Fetch data based on report type
if (!empty($reportType) && !empty($startDate) && !empty($endDate)) {
    if ($reportType == "invoice_report") {
        $query = "SELECT invoice.invoice_no AS 'Invoice No', invoice.date AS 'Date', 
                         customer.first_name AS 'Customer First Name', customer.last_name AS 'Customer Last Name', 
                         district.district AS 'District', invoice.item_count AS 'Item Count', invoice.amount AS 'Total Amount' 
                  FROM invoice 
                  JOIN customer ON invoice.customer = customer.id 
                  JOIN district ON customer.district = district.id 
                  WHERE invoice.date BETWEEN :startDate AND :endDate";
    } elseif ($reportType == "invoice_item_report") {
        $query = "SELECT invoice.invoice_no AS 'Invoice No', invoice.date AS 'Date', 
                         customer.first_name AS 'Customer First Name', customer.last_name AS 'Customer Last Name', 
                         item.item_name AS 'Item Name', item.item_code AS 'Item Code', 
                         item_category.category AS 'Item Category', item_subcategory.sub_category AS 'Item Sub Category', 
                         invoice_master.unit_price AS 'Item Unit Price' 
                  FROM invoice_master 
                  JOIN invoice ON invoice_master.invoice_no = invoice.invoice_no 
                  JOIN customer ON invoice.customer = customer.id 
                  JOIN item ON invoice_master.item_id = item.id 
                  JOIN item_category ON item.item_category = item_category.id 
                  JOIN item_subcategory ON item.item_subcategory = item_subcategory.id 
                  WHERE invoice.date BETWEEN :startDate AND :endDate";
    } elseif ($reportType == "item_report") {
        $query = "SELECT item.item_name AS 'Item Name', 
                         item_category.category AS 'Item Category', 
                         item_subcategory.sub_category AS 'Item Sub Category', 
                         SUM(invoice_master.quantity) AS 'Total Quantity' 
                  FROM invoice_master 
                  JOIN item ON invoice_master.item_id = item.id 
                  JOIN item_category ON item.item_category = item_category.id 
                  JOIN item_subcategory ON item.item_subcategory = item_subcategory.id 
                  GROUP BY item.item_name, item_category.category, item_subcategory.sub_category";
    }

    $stmt = $conn->prepare($query);
    if ($reportType == "invoice_report" || $reportType == "invoice_item_report") {
        $stmt->bindParam(':startDate', $startDate);
        $stmt->bindParam(':endDate', $endDate);
    }
    
    if ($stmt->execute()) {
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $errorInfo = $stmt->errorInfo();
        echo "<p class='alert alert-danger'>SQL Error: " . $errorInfo[2] . "</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            display: flex;
            background-color: #f0f2f5;
            font-family: 'Arial', sans-serif;
        }
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #343a40;
            padding-top: 20px;
            position: fixed;
            color: white;
        }
        .sidebar h4 {
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            font-size: 16px;
        }
        .sidebar a:hover, .sidebar .active {
            background-color: #495057;
            border-left: 4px solid #ffcc00;
        }
        .content {
            margin-left: 270px;
            padding: 30px;
            width: 100%;
        }
        .dashboard-card {
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Admin Panel</h4>
        <a href="../index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <a href="../customers/add_customer.php" class="sub-menu">- Add Customer</a>
        <a href="../customers/list_customers.php" class="sub-menu">- View Customers</a>
        <a href="#"><i class="fa-solid fa-box"></i> Manage Items</a>
        <a href="../items/add_item.php" class="sub-menu">- Add Item</a>
        <a href="../items/list_items.php" class="sub-menu">- View Items</a>
        <a href="reports.php" class="active"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="../logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>
    
    <!-- Content -->
    <div class="content">
        <h2 class="mb-4">Generate Reports</h2>
        <form method="post" action="" class="border p-4 rounded shadow-sm">
            <div class="mb-3">
                <label class="form-label">Select Report Type:</label>
                <select name="report_type" class="form-select" required>
                    <option value="invoice_report">Invoice Report</option>
                    <option value="invoice_item_report">Invoice Item Report</option>
                    <option value="item_report">Item Report</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Start Date:</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">End Date:</label>
                <input type="date" name="end_date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <?php if (!empty($data)) { ?>
            <h3 class="mt-4">Report Results</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped mt-3">
                    <thead class="table-dark">
                        <tr>
                            <?php foreach (array_keys($data[0]) as $header) { echo "<th>$header</th>"; } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $row) {
                            echo "<tr>";
                            foreach ($row as $value) { echo "<td>$value</td>"; }
                            echo "</tr>";
                        } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn = null; ?>
