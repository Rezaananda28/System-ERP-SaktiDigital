<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../config/db.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid request!'); window.location.href='list_customers.php';</script>";
    exit();
}

$customer_id = $_GET['id'];

// Fetch customer
$sql = "SELECT * FROM customer WHERE id = :customer_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':customer_id', $customer_id);
$stmt->execute();
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo "<script>alert('Customer not found!'); window.location.href='list_customers.php';</script>";
    exit();
}

// Fetch districts
$sql = "SELECT * FROM district";
$stmt = $conn->prepare($sql);
$stmt->execute();
$districts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $contact_number = $_POST['contact_number'];
    $district = $_POST['district'];

    $sql = "UPDATE customer 
            SET title = :title, first_name = :first_name, middle_name = :middle_name, 
                last_name = :last_name, contact_no = :contact_number, district = :district 
            WHERE id = :customer_id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':first_name', $first_name);
    $stmt->bindParam(':middle_name', $middle_name);
    $stmt->bindParam(':last_name', $last_name);
    $stmt->bindParam(':contact_number', $contact_number);
    $stmt->bindParam(':district', $district);
    $stmt->bindParam(':customer_id', $customer_id);

    if ($stmt->execute()) {
        echo "<script>alert('Customer updated successfully!'); window.location.href='list_customers.php';</script>";
    } else {
        echo "<script>alert('Error updating customer.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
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

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>F1 ERP SaktiDigital</h4>
        <a href="../index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#" class="active"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <a href="add_customer.php" class="sub-menu">+ Add Customer</a>
        <a href="list_customers.php" class="sub-menu">📋 View Customers</a>
        <a href="#"><i class="fa-solid fa-box"></i> Manage Items</a>
        <a href="../items/add_item.php" class="sub-menu">+ Add Item</a>
        <a href="../items/list_items.php" class="sub-menu">📦 View Items</a>
        <a href="../reports/reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="../logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h2><i class="fa fa-user-pen"></i> Edit Customer</h2>
        <div class="form-container">
            <form method="POST">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <select name="title" id="title" class="form-select" required>
                        <?php foreach (['Mr', 'Mrs', 'Miss', 'Dr'] as $opt): ?>
                            <option value="<?= $opt ?>" <?= $customer['title'] == $opt ? 'selected' : '' ?>><?= $opt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($customer['first_name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($customer['middle_name']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($customer['last_name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($customer['contact_no']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">District</label>
                    <select name="district" class="form-select" required>
                        <?php foreach ($districts as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= $customer['district'] == $d['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['district']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update</button>
                <a href="list_customers.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>

<?php $conn = null; ?>
