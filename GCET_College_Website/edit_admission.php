
<?php

require 'db_connect.php';

$id = $_GET['id'] ?? '';

$stmt = $conn->prepare("SELECT * FROM admissions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Admission record not found.");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Admission</title>
</head>
<body>

<h2>Edit Admission Record</h2>

<form action="update_admission.php" method="POST">

    <input type="hidden" name="id"
           value="<?php echo $row['id']; ?>">

    Name:
    <input type="text" name="student_name"
           value="<?php echo htmlspecialchars($row['student_name']); ?>" required>
    <br><br>

    Roll Number:
    <input type="text" name="roll_number"
           value="<?php echo htmlspecialchars($row['roll_number']); ?>" required>
    <br><br>

    Email:
    <input type="email" name="email"
           value="<?php echo htmlspecialchars($row['email']); ?>" required>
    <br><br>

    Mobile:
    <input type="text" name="mobile"
           value="<?php echo htmlspecialchars($row['mobile']); ?>" required>
    <br><br>

    Course:
    <input type="text" name="course"
           value="<?php echo htmlspecialchars($row['course']); ?>" required>
    <br><br>

    Gender:
    <input type="text" name="gender"
           value="<?php echo htmlspecialchars($row['gender']); ?>" required>
    <br><br>

    <button type="submit">Update Record</button>

</form>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
