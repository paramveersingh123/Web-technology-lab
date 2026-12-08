
<?php

require 'db_connect.php';

$id = $_GET['id'] ?? '';

$stmt = $conn->prepare("DELETE FROM admissions WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: admin_admissions.php");
    exit();
} else {
    echo "Error deleting record.";
}

$stmt->close();
$conn->close();

?>
