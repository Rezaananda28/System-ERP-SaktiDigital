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

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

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

    <style>
        body {
            display: flex;
            background-color: #0a1f44;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            color: #ff8800ff;
        }

        .sidebar {
            width: 260px;
            background-color: #0d163a;
            padding: 25px 15px;
            height: 100vh;
            position: fixed;
            overflow-y: auto;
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
            margin-top: -5px;
        }

        .sub-menu a {
            font-size: 14px;
            color: #649fdaff;
            padding: 8px 16px;
            margin-bottom: 4px;
        }

        .sub-menu a:hover {
            background-color: #22356b;
        }

        .content {
            margin-left: 260px;
            padding: 50px 30px;
            width: 100%;
            min-height: 100vh;
            background-color: #22356b;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(255, 255, 255, 1);
            text-align: center;
            animation: fadeIn 0.6s ease-in-out;
            max-width: 600px;
            width: 100%;
        }

        .welcome-card i {
            font-size: 48px;
            color: #1d74f5;
            margin-bottom: 15px;
        }

        .welcome-card h2 {
            font-size: 26px;
            margin-bottom: 15px;
            color: #1d1d1d;
        }

        .welcome-card p {
            color: #444;
            font-size: 16px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>F1 ERP SaktiDigital</h4>
        <a href="index.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>

        <a href="#" class="toggle-menu"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <div class="sub-menu">
            <a href="customers/add_customer.php">+ Add Customer</a>
            <a href="customers/list_customers.php">🔍 View Customers</a>
        </div>

        <a href="#" class="toggle-menu"><i class="fa-solid fa-box"></i> Manage Items</a>
        <div class="sub-menu">
            <a href="items/add_item.php">+ Add Item</a>
            <a href="items/list_items.php">📦 View Items</a>
        </div>

        <a href="reports/reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="welcome-card">
            <i class="fa-solid fa-hand-wave"></i>
            <h2>SELAMAT DATANG, AdminSaktiDigital <?= htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p>Kami senang Anda kembali. Kelola dasbor Anda secara efisien dan mudah.</p>
        </div>
    </div>

</body>
</html>
