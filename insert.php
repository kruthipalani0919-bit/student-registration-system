<?php
include "db.php";

// Check if form is submitted
if (isset($_POST['name'])) {

    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $course = $_POST['course'];
    $phone  = $_POST['phone'];

    // SQL query to insert data
    $sql = "INSERT INTO students (name, email, course, phone)
            VALUES ('$name', '$email', '$course', '$phone')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>Student Registered Successfully</h3>";
        echo "<a href='index.php'>Go Back</a> | ";
        echo "<a href='view.php'>View Students</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
