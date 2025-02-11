<?php
include '../config/db.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid request!'); window.location.href='list_items.php';</script>";
    exit();
}

$item_id = $_GET['id'];

$sql = "DELETE FROM item WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $item_id);

if ($stmt->execute()) {
    echo "<script>alert('Item deleted successfully!'); window.location.href='list_items.php';</script>";
} else {
    echo "<script>alert('Error deleting item.'); window.location.href='list_items.php';</script>";
}
?>
