<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../config/db.php';

// Fetch customers with district names
$sql = "SELECT c.id, c.title, c.first_name, c.middle_name, c.last_name, c.contact_no, d.district 
        FROM customer c 
        LEFT JOIN district d ON c.district = d.id";
$stmt = $conn->prepare($sql);
$stmt->execute();
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            display: flex;
            margin: 0;
            background-color: #0a1f44;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background-color: #0d163a;
            padding: 25px 15px;
            color: white;
            position: fixed;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            margin-bottom: 8px;
            color: #cfd8dc;
            font-size: 16px;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .sidebar a:hover, .sidebar .active {
            background-color: #1d2f6f;
            color: #ffffff;
        }

        .sidebar .sub-menu {
            padding-left: 20px;
            font-size: 15px;
            color: #b0bec5;
        }

        .content {
            margin-left: 260px;
            padding: 40px;
            width: 100%;
            background-color: #e9f2ff;
            min-height: 100vh;
        }

        h2 {
            color: #0a1f44;
            margin-bottom: 30px;
        }

        .table-wrapper {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-warning, .btn-danger {
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4>F1 ERP SaktiDigital</h4>
        <a href="../index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#" class="active"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <a href="add_customer.php" class="sub-menu">+ Add Customer</a>
        <a href="list_customers.php" class="sub-menu active">📋 View Customers</a>
        <a href="#"><i class="fa-solid fa-box"></i> Manage Items</a>
        <a href="../items/add_item.php" class="sub-menu">+ Add Item</a>
        <a href="../items/list_items.php" class="sub-menu">📦 View Items</a>
        <a href="../reports/reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="../logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h2><i class="fa-solid fa-address-book"></i> Customer List</h2>

        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>First Name</th>
                            <th>Middle Name</th>
                            <th>Last Name</th>
                            <th>Contact No</th>
                            <th>District</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['id']); ?></td>
                                <td><?= htmlspecialchars($customer['title']); ?></td>
                                <td><?= htmlspecialchars($customer['first_name']); ?></td>
                                <td><?= htmlspecialchars($customer['middle_name'] ?: '-'); ?></td>
                                <td><?= htmlspecialchars($customer['last_name']); ?></td>
                                <td><?= htmlspecialchars($customer['contact_no']); ?></td>
                                <td><?= htmlspecialchars($customer['district'] ?: 'Unknown'); ?></td>
                                <td>
                                    <a href="edit_customer.php?id=<?= $customer['id']; ?>" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                    <a href="delete_customer.php?id=<?= $customer['id']; ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure?')">
                                        <i class="fa fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($customers)) : ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">No customer data found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>

<?php $conn = null; ?>
