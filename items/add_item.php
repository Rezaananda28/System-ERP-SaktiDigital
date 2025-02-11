<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../config/db.php';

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_code = $_POST['item_code'];
    $item_category = $_POST['item_category'];
    $item_subcategory = $_POST['item_subcategory'];
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $unit_price = $_POST['unit_price'];

    $sql = "INSERT INTO item (item_code, item_category, item_subcategory, item_name, quantity, unit_price) 
            VALUES (:item_code, :item_category, :item_subcategory, :item_name, :quantity, :unit_price)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':item_code', $item_code);
    $stmt->bindParam(':item_category', $item_category);
    $stmt->bindParam(':item_subcategory', $item_subcategory);
    $stmt->bindParam(':item_name', $item_name);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':unit_price', $unit_price);

    if ($stmt->execute()) {
        echo "<script>alert('Item registered successfully!'); window.location.href='list_items.php';</script>";
    } else {
        echo "<script>alert('Error registering item.'); window.location.href='add_item.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            display: flex;
            background-color: #f0f2f5;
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
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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
        <h2 class="mb-4">Add Item</h2>
        <div class="card p-4">
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="item_code" class="form-label">Item Code</label>
                    <input type="text" name="item_code" id="item_code" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="item_category" class="form-label">Item Category</label>
                    <select name="item_category" id="item_category" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?= $category['id'] ?>"><?= $category['category'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="item_subcategory" class="form-label">Item Subcategory</label>
                    <select name="item_subcategory" id="item_subcategory" class="form-control" required>
                        <option value="">Select Subcategory</option>
                        <?php foreach ($subcategories as $subcategory) : ?>
                            <option value="<?= $subcategory['id'] ?>"><?= $subcategory['sub_category'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="item_name" class="form-label">Item Name</label>
                    <input type="text" name="item_name" id="item_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="unit_price" class="form-label">Unit Price</label>
                    <input type="number" step="0.01" name="unit_price" id="unit_price" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Register Item</button>
                <a href="list_items.php" class="btn btn-secondary"><i class="fa fa-times"></i> Cancel</a>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn = null; ?>
