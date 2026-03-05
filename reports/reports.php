<?php
include '../config/db.php';
include '../fungsi/view/view.php';

$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $reportType = $_POST['report_type'];
  $startDate = $_POST['start_date'];
  $endDate = $_POST['end_date'];

  $view = new view($conn); // BUKAN $config ya!

  if ($reportType === 'invoice_report') {
    $data = $view->getInvoiceReport($startDate, $endDate);
  } elseif ($reportType === 'invoice_item_report') {
    $data = $view->getInvoiceItemReport($startDate, $endDate);
  } elseif ($reportType === 'item_report') {
    $data = $view->getItemReport($startDate, $endDate);
  }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ERP Reports</title>

  <!-- CSS & Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

  <style>
    /* ✅ TARUH CSS UNTUK SIDEBAR DAN LAYOUT DI SINI */
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      display: flex;
    }

    .sidebar {
      width: 260px;
      height: 100vh;
      background-color: #002B5B;
      padding: 25px 15px;
      color: white;
      position: fixed;
    }

    .sidebar a {
      display: block;
      padding: 10px 15px;
      text-decoration: none;
      color: #fff;
      border-radius: 6px;
      margin-bottom: 10px;
    }

    .sidebar a.active,
    .sidebar a:hover {
      background-color: #004080;
    }

    .content {
      margin-left: 270px;
      padding: 40px 30px;
      width: 100%;
    }
  </style>
</head>

<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center mb-4">ERP SaktiDigital</h4>
    <a href="../index.php"><i class="fa fa-gauge"></i> Dashboard</a>
    <a href="../customers/list_customers.php"><i class="fa fa-users"></i> Customers</a>
    <a href="../items/list_items.php"><i class="fa fa-box"></i> Items</a>
    <a href="reports.php" class="active"><i class="fa fa-chart-line"></i> Reports</a>
    <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Content -->
  <div class="content">
    <h2>Generate Reports</h2>

    <!-- Report Form -->
    <div class="bg-white p-4 rounded shadow-sm mb-4">
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Select Report Type:</label>
            <select name="report_type" class="form-select" required>
              <option value="invoice_report">Invoice Report</option>
              <option value="invoice_item_report">Invoice Item Report</option>
              <option value="item_report">Item Report</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Start Date:</label>
            <input type="date" name="start_date" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">End Date:</label>
            <input type="date" name="end_date" class="form-control" required>
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100"><i class="fa fa-search me-2"></i>Search</button>
          </div>
        </div>
      </form>
    </div>

    <!-- Report Results -->
    <?php if (!empty($data)) : ?>
      <h5 class="mb-3">Report Result:</h5>
      <div class="table-responsive bg-white p-3 rounded shadow-sm">
        <table class="table table-bordered table-hover">
          <thead class="table-primary">
            <tr>
              <?php foreach (array_keys($data[0]) as $col) : ?>
                <th><?= htmlspecialchars($col); ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data as $row) : ?>
              <tr>
                <?php foreach ($row as $value) : ?>
                  <td><?= htmlspecialchars($value); ?></td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
      <div class="alert alert-warning">No data found for selected filter.</div>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>