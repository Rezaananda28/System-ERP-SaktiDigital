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

// Fetch customer data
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

// Handle form submission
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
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
        <h2 class="mb-4">Edit Customer</h2>
        <div class="card p-4">
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <select name="title" id="title" class="form-control" required>
                        <option value="Mr" <?= ($customer['title'] == 'Mr') ? 'selected' : '' ?>>Mr</option>
                        <option value="Mrs" <?= ($customer['title'] == 'Mrs') ? 'selected' : '' ?>>Mrs</option>
                        <option value="Miss" <?= ($customer['title'] == 'Miss') ? 'selected' : '' ?>>Miss</option>
                        <option value="Dr" <?= ($customer['title'] == 'Dr') ? 'selected' : '' ?>>Dr</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" value="<?= htmlspecialchars($customer['first_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" class="form-control" value="<?= htmlspecialchars($customer['middle_name']) ?>">
                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" value="<?= htmlspecialchars($customer['last_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" class="form-control" value="<?= htmlspecialchars($customer['contact_no']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="district" class="form-label">District</label>
                    <select name="district" id="district" class="form-control" required>
                        <?php foreach ($districts as $d) : ?>
                            <option value="<?= $d['id'] ?>" <?= ($customer['district'] == $d['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['district']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update</button>
                <a href="list_customers.php" class="btn btn-secondary"><i class="fa fa-times"></i> Cancel</a>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn = null; ?>
