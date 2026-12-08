
<?php

require 'db_connect.php';

$sql = "SELECT * FROM admissions ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Admissions</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Admission Records</h2>

<table border="1" cellpadding="10" cellspacing="0">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Roll Number</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Course</th>
    <th>Gender</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo htmlspecialchars($row['id']); ?></td>
    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
    <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['mobile']); ?></td>
    <td><?php echo htmlspecialchars($row['course']); ?></td>
    <td><?php echo htmlspecialchars($row['gender']); ?></td>
    <td style="text-align: center;">
    <a href="edit_admission.php?id=<?php echo $row['id']; ?>">
        Edit
    </a>
    </td>

    <td style="text-align: center;">
    <a href="delete_admission.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this record?');">
        Delete
    </a>
</td>
</tr>


<?php } ?>

</table>

</body>
</html>
