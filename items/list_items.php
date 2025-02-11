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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let toggles = document.querySelectorAll(".toggle-menu");
            toggles.forEach(toggle => {
                toggle.addEventListener("click", function() {
                    let submenu = this.nextElementSibling;
                    submenu.style.display = submenu.style.display === "block" ? "none" : "block";
                });
            });
        });
    </script>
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
        .sub-menu {
            display: none;
            padding-left: 20px;
        }
        .content {
            margin-left: 270px;
            padding: 30px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4>Admin Panel</h4>
        <a href="../index.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#" class="toggle-menu"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <div class="sub-menu">
            <a href="../customers/add_customer.php">- Add Customer</a>
            <a href="../customers/list_customers.php">- View Customers</a>
        </div>
        <a href="#" class="toggle-menu"><i class="fa-solid fa-box"></i> Manage Items</a>
        <div class="sub-menu">
            <a href="add_item.php">- Add Item</a>
            <a href="list_items.php">- View Items</a>
        </div>
        <a href="../reports/reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="../logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h2>Item List</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Code</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Actions</th>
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
                        <td><?= $item['unit_price']; ?></td>
                        <td>
                            <a href="edit_item.php?id=<?= $item['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_item.php?id=<?= $item['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
