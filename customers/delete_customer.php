<?php
include '../config/db.php';

if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];

    $sql = "DELETE FROM customer WHERE id = :customer_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':customer_id', $customer_id);

    if ($stmt->execute()) {
        echo "<script>alert('Customer deleted successfully!'); window.location.href='list_customers.php';</script>";
    } else {
        echo "<script>alert('Error deleting customer.'); window.location.href='list_customers.php';</script>";
    }
}
?>
