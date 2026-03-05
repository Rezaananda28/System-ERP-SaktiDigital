<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../config/db.php';

// Fetch districts
$sql = "SELECT id, district FROM district";
$stmt = $conn->prepare($sql);
$stmt->execute();
$districts = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $contact_number = $_POST['contact_number'];
    $district_id = $_POST['district'];

    $sql = "INSERT INTO customer (title, first_name, middle_name, last_name, contact_no, district) 
            VALUES (:title, :first_name, :middle_name, :last_name, :contact_number, :district)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':first_name', $first_name);
    $stmt->bindParam(':middle_name', $middle_name);
    $stmt->bindParam(':last_name', $last_name);
    $stmt->bindParam(':contact_number', $contact_number);
    $stmt->bindParam(':district', $district_id);

    if ($stmt->execute()) {
        echo "<script>alert('Customer registered successfully!'); window.location.href='list_customers.php';</script>";
    } else {
        echo "<script>alert('Error registering customer.'); window.location.href='add_customer.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Customer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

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

        form {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        label {
            font-weight: 500;
        }

        .btn-primary {
            background-color: #0a1f44;
            border: none;
        }

        .btn-primary:hover {
            background-color: #072048;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4>F1 ERP SaktiDigital</h4>
        <a href="../index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="#" class="active"><i class="fa-solid fa-users"></i> Manage Customers</a>
        <a href="add_customer.php" class="sub-menu active">+ Add Customer</a>
        <a href="list_customers.php" class="sub-menu">🔍 View Customers</a>
        <a href="#"><i class="fa-solid fa-box"></i> Manage Items</a>
        <a href="../items/add_item.php" class="sub-menu">+ Add Item</a>
        <a href="../items/list_items.php" class="sub-menu">📦 View Items</a>
        <a href="../reports/reports.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
        <a href="../logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h2><i class="fa-solid fa-user-plus"></i> Add New Customer</h2>

        <form method="POST">
            <div class="row">
                <div class="mb-3 col-md-3">
                    <label for="title" class="form-label">Title</label>
                    <select name="title" id="title" class="form-select" required>
                        <option value="Mr">Mr</option>
                        <option value="Mrs">Mrs</option>
                        <option value="Miss">Miss</option>
                        <option value="Dr">Dr</option>
                    </select>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" required>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" class="form-control">
                </div>
                <div class="mb-3 col-md-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" class="form-control" required>
                </div>
                <div class="mb-3 col-md-6">
                    <label for="district" class="form-label">District</label>
                    <select name="district" id="district" class="form-select" required>
                        <option value="">Select District</option>
                        <?php foreach ($districts as $district) : ?>
                            <option value="<?= $district['id']; ?>"><?= $district['district']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                <i class="fa fa-save"></i> Register
            </button>
        </form>
    </div>

</body>
</html>

<?php $conn = null; ?>
