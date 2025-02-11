<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let toggles = document.querySelectorAll(".toggle-menu");
            toggles.forEach(toggle => {
                toggle.addEventListener("click", function () {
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
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }
        .welcome-card h2 {
            color: #007bff;
            font-size: 28px;
        }
        .welcome-card p {
            font-size: 18px;
            color: #555;
        }
        .welcome-card i {
            font-size: 50px;
            color: #007bff;
            margin-bottom: 15px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4>Admin Panel</h4>
        <a href="index.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#" class="toggle-menu"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <div class="sub-menu">
            <a href="customers/add_customer.php">- Add Customer</a>
            <a href="customers/list_customers.php">- View Customers</a>
        </div>
        <a href="#" class="toggle-menu"><i class="fa-solid fa-box"></i> Manage Items</a>
        <div class="sub-menu">
            <a href="items/add_item.php">- Add Item</a>
            <a href="items/list_items.php">- View Items</a>
        </div>
        <a href="reports/reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>
    
    <div class="content">
        <div class="welcome-card">
            <i class="fa-solid fa-hand-wave"></i>
            <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p>We're glad to have you back. Manage your dashboard efficiently.</p>
        </div>
    </div>

</body>
</html>
