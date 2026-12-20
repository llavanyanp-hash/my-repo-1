<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["student_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = $_POST["course"];
    $qualification = $_POST["qualification"];

    if (
        $name == "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone) ||
        $course == "" ||
        $qualification == ""
    ) {
        die("Please enter valid details.");
    }

    $stmt = $conn->prepare(
        "INSERT INTO students
        (student_name, email, phone, course, qualification)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $name,
        $email,
        $phone,
        $course,
        $qualification
    );

    if ($stmt->execute()) {

        echo "<h1>Registration Successful!</h1>";
        echo "<p>Thank you, " .
             htmlspecialchars($name) . ".</p>";
        echo "<p>Your details have been saved.</p>";
        echo "<a href='index.php'>Back to Home</a>";

    } else {
        echo "Registration failed. Please try again.";
    }

    $stmt->close();
}

$conn->close();

?>
if ($stmt->execute()) 
?>