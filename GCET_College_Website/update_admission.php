
<?php

require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $name = trim($_POST['student_name']);
    $roll = trim($_POST['roll_number']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $course = trim($_POST['course']);
    $gender = trim($_POST['gender']);

    if ($name == "" || $roll == "" || $email == "" ||
        $mobile == "" || $course == "" || $gender == "") {

        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    }

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        die("Mobile number must contain 10 digits.");
    }

    $stmt = $conn->prepare(
        "UPDATE admissions
         SET student_name=?, roll_number=?, email=?,
             mobile=?, course=?, gender=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "ssssssi",
        $name, $roll, $email, $mobile, $course, $gender, $id
    );

    if ($stmt->execute()) {
        header("Location: admin_admissions.php");
        exit();
    } else {
        echo "Error updating record.";
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Invalid request.";
}

?>
