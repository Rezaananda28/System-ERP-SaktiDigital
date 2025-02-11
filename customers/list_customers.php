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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List</title>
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
        .table-responsive {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Admin Panel</h4>
        <a href="../index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#" class="active"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <a href="add_customer.php" class="sub-menu active">- Add Customer</a>
        <a href="list_customers.php" class="sub-menu">- View Customers</a>
        <a href="#"><i class="fa-solid fa-box"></i> Manage Items</a>
        <a href="../items/add_item.php" class="sub-menu">- Add Item</a>
        <a href="../items/list_items.php" class="sub-menu">- View Items</a>
        <a href="../reports/reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="../logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>
    
    <!-- Content -->
    <div class="content">
        <h2 class="mb-4">Customer List</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>First Name</th>
                        <th>Middle Name</th>
                        <th>Last Name</th>
                        <th>Contact Number</th>
                        <th>District</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer) : ?>
                        <tr>
                            <td><?= htmlspecialchars($customer['id']); ?></td>
                            <td><?= htmlspecialchars($customer['title']); ?></td>
                            <td><?= htmlspecialchars($customer['first_name']); ?></td>
                            <td><?= htmlspecialchars($customer['middle_name'] ?: '-'); ?></td>
                            <td><?= htmlspecialchars($customer['last_name']); ?></td>
                            <td><?= htmlspecialchars($customer['contact_no']); ?></td>
                            <td><?= htmlspecialchars($customer['district'] ?: 'Unknown'); ?></td>
                            <td>
                                <a href='edit_customer.php?id=<?= $customer['id']; ?>' class='btn btn-warning btn-sm'><i class="fa fa-edit"></i> Edit</a>
                                <a href='delete_customer.php?id=<?= $customer['id']; ?>' class='btn btn-danger btn-sm' onclick='return confirm("Are you sure?")'><i class="fa fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn = null; ?>
