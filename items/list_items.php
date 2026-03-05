<?php
include '../config/db.php';

// Fetch items with category and subcategory names
$sql = "SELECT item.id, item.item_code, item.item_name, item.quantity, item.unit_price, 
               item_category.category, item_subcategory.sub_category 
        FROM item 
        JOIN item_category ON item.item_category = item_category.id 
        JOIN item_subcategory ON item.item_subcategory = item_subcategory.id";
$stmt = $conn->prepare($sql);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #0a1f44;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #0d163a;
            padding: 25px 15px;
            position: fixed;
            color: white;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            color: #ffffff;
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

        .sidebar i {
            margin-right: 10px;
        }

        .sub-menu {
            display: none;
            padding-left: 20px;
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
            margin-bottom: 25px;
        }

        .table thead {
            background-color: #1d2f6f;
            color: white;
        }

        .btn-warning {
            background-color: #f0ad4e;
            border: none;
        }

        .btn-warning:hover {
            background-color: #ec971f;
        }

        .btn-danger {
            background-color: #d9534f;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c9302c;
        }

        .table td, .table th {
            vertical-align: middle;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".toggle-menu").forEach(toggle => {
                toggle.addEventListener("click", function () {
                    const submenu = this.nextElementSibling;
                    submenu.style.display = submenu.style.display === "block" ? "none" : "block";
                });
            });
        });
    </script>
</head>

<body>
    <div class="sidebar">
        <h4>F1 ERP SaktiDigital</h4>
        <a href="../index.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#" class="toggle-menu"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <div class="sub-menu">
            <a href="../customers/add_customer.php">+ Add Customer</a>
            <a href="../customers/list_customers.php">🔍 View Customers</a>
        </div>
        <a href="#" class="toggle-menu"><i class="fa-solid fa-box"></i> Manage Items</a>
        <div class="sub-menu">
            <a href="add_item.php">+ Add Item</a>
            <a href="list_items.php">📦 View Items</a>
        </div>
        <a href="../reports/reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="../logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h2><i class="fa-solid fa-box"></i> Item List</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover shadow-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item) : ?>
                        <tr>
                            <td><?= $item['id']; ?></td>
                            <td><?= $item['item_code']; ?></td>
                            <td><?= $item['item_name']; ?></td>
                            <td><?= $item['category']; ?></td>
                            <td><?= $item['sub_category']; ?></td>
                            <td><?= $item['quantity']; ?></td>
                            <td>Rp.<?= number_format($item['unit_price'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <a href="edit_item.php?id=<?= $item['id']; ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                                <a href="delete_item.php?id=<?= $item['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($items)) : ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No items available.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
