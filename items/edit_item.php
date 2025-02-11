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
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { display: flex; background-color: #f0f2f5; }
        .sidebar { width: 260px; height: 100vh; background: #343a40; padding-top: 20px; position: fixed; color: white; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 12px 20px; }
        .sidebar a:hover, .sidebar .active { background-color: #495057; border-left: 4px solid #ffcc00; }
        .sub-menu { display: none; padding-left: 20px; }
        .content { margin-left: 270px; padding: 30px; width: 100%; }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let toggles = document.querySelectorAll(".toggle-menu");
            toggles.forEach(toggle => {
                toggle.addEventListener("click", function() {
                    let submenu = this.nextElementSibling;
                    submenu.style.display = (submenu.style.display === "block") ? "none" : "block";
                });
            });
        });
    </script>
</head>
<body>
    <div class="sidebar">
        <h4>Admin Panel</h4>
        <a href="../index.php" class="active">Dashboard</a>
        <a href="#" class="toggle-menu">Manage Customers</a>
        <div class="sub-menu">
            <a href="../customers/add_customer.php">- Add Customer</a>
            <a href="../customers/list_customers.php">- View Customers</a>
        </div>
        <a href="#" class="toggle-menu">Manage Items</a>
        <div class="sub-menu">
            <a href="add_item.php">- Add Item</a>
            <a href="list_items.php">- View Items</a>
        </div>
        <a href="../reports/reports.php">Reports</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="content">
        <h2>Edit Item</h2>
        <form method="POST">
            <div class="form-group">
                <label for="item_code">Item Code</label>
                <input type="text" name="item_code" class="form-control" value="<?= $item['item_code']; ?>" required>
            </div>
            <div class="form-group">
                <label for="item_category">Item Category</label>
                <select name="item_category" class="form-control" required>
                    <?php foreach ($categories as $category) : ?>
                        <option value="<?= $category['id']; ?>" <?= ($item['item_category'] == $category['id']) ? 'selected' : ''; ?>>
                            <?= $category['category']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="item_subcategory">Item Subcategory</label>
                <select name="item_subcategory" class="form-control" required>
                    <?php foreach ($subcategories as $subcategory) : ?>
                        <option value="<?= $subcategory['id']; ?>" <?= ($item['item_subcategory'] == $subcategory['id']) ? 'selected' : ''; ?>>
                            <?= $subcategory['sub_category']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="item_name">Item Name</label>
                <input type="text" name="item_name" class="form-control" value="<?= $item['item_name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" class="form-control" value="<?= $item['quantity']; ?>" required>
            </div>
            <div class="form-group">
                <label for="unit_price">Unit Price</label>
                <input type="number" step="0.01" name="unit_price" class="form-control" value="<?= $item['unit_price']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Item</button>
            <a href="list_items.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
