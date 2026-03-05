<?php 
include '../config/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid request!'); window.location.href='list_items.php';</script>";
    exit();
}

$item_id = $_GET['id'];

// Fetch item details
$sql = "SELECT * FROM item WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $item_id);
$stmt->execute();
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    echo "<script>alert('Item not found!'); window.location.href='list_items.php';</script>";
    exit();
}

// Fetch categories
$sql = "SELECT id, category FROM item_category";
$stmt = $conn->prepare($sql);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch subcategories
$sql = "SELECT id, sub_category FROM item_subcategory";
$stmt = $conn->prepare($sql);
$stmt->execute();
$subcategories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_code = $_POST['item_code'];
    $item_category = $_POST['item_category'];
    $item_subcategory = $_POST['item_subcategory'];
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $unit_price = $_POST['unit_price'];

    $sql = "UPDATE item SET item_code = :item_code, item_category = :item_category, item_subcategory = :item_subcategory, 
                item_name = :item_name, quantity = :quantity, unit_price = :unit_price WHERE id = :id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':item_code', $item_code);
    $stmt->bindParam(':item_category', $item_category);
    $stmt->bindParam(':item_subcategory', $item_subcategory);
    $stmt->bindParam(':item_name', $item_name);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':unit_price', $unit_price);
    $stmt->bindParam(':id', $item_id);

    if ($stmt->execute()) {
        echo "<script>alert('Item updated successfully!'); window.location.href='list_items.php';</script>";
    } else {
        echo "<script>alert('Error updating item.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            background-color: #0a1f44;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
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

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            color: #0a1f44;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .btn-primary {
            background-color: #1d74f5;
            border: none;
        }

        .btn-primary:hover {
            background-color: #155dc1;
        }

        .btn-secondary {
            background-color: #888;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #666;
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

    <!-- Sidebar -->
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

    <!-- Content -->
    <div class="content">
        <div class="card">
            <h2>Edit Item</h2>
            <form method="POST">
                <div class="mb-3">
                    <label for="item_code" class="form-label">Item Code</label>
                    <input type="text" name="item_code" class="form-control" value="<?= $item['item_code']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="item_category" class="form-label">Item Category</label>
                    <select name="item_category" class="form-select" required>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?= $category['id']; ?>" <?= ($item['item_category'] == $category['id']) ? 'selected' : ''; ?>>
                                <?= $category['category']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="item_subcategory" class="form-label">Item Subcategory</label>
                    <select name="item_subcategory" class="form-select" required>
                        <?php foreach ($subcategories as $subcategory) : ?>
                            <option value="<?= $subcategory['id']; ?>" <?= ($item['item_subcategory'] == $subcategory['id']) ? 'selected' : ''; ?>>
                                <?= $subcategory['sub_category']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="item_name" class="form-label">Item Name</label>
                    <input type="text" name="item_name" class="form-control" value="<?= $item['item_name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="<?= $item['quantity']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="unit_price" class="form-label">Unit Price</label>
                    <input type="number" step="0.01" name="unit_price" class="form-control" value="<?= $item['unit_price']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Item</button>
                <a href="list_items.php" class="btn btn-secondary"><i class="fa fa-times"></i> Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>
