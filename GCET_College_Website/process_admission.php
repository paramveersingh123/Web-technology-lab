<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['student_name'] ?? '');
    $roll = trim($_POST['roll_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $gender = trim($_POST['gender'] ?? '');

    $errors = [];

    if ($name == "" || $roll == "" || $email == "" ||
        $mobile == "" || $course == "" || $gender == "") {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Mobile number must contain 10 digits.";
    }

    if (empty($errors)) {

        $stmt = $conn->prepare(
            "INSERT INTO admissions
            (student_name, roll_number, email, mobile, course, gender)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $name, $roll, $email, $mobile, $course, $gender
        );

        if ($stmt->execute()) {
            echo "<h2>Admission Submitted Successfully!</h2>";
            echo "Name: " . htmlspecialchars($name) . "<br>";
            echo "Roll Number: " . htmlspecialchars($roll) . "<br>";
            echo "Email: " . htmlspecialchars($email) . "<br>";
            echo "Mobile: " . htmlspecialchars($mobile) . "<br>";
            echo "Course: " . htmlspecialchars($course) . "<br>";
            echo "Gender: " . htmlspecialchars($gender);
        } else {
            echo "Error submitting admission.";
        }

        $stmt->close();

    } else {
        foreach ($errors as $error) {
            echo htmlspecialchars($error) . "<br>";
        }
    }

    $conn->close();

} else {
    echo "Invalid request.";
}

?>
