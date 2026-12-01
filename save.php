<?php
// Database Connection
$con = mysqli_connect("localhost", "root", "", "guideway");

if (!$con) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data safely
    $fname = mysqli_real_escape_string($con, trim($_POST['fname']));
    $password = trim($_POST['password']);
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $city = mysqli_real_escape_string($con, trim($_POST['city']));
    $phone = mysqli_real_escape_string($con, trim($_POST['phone']));

    // Basic validation
    if (empty($fname) || empty($password) || empty($email) || empty($city) || empty($phone)) {
        echo "<script>alert('All fields are required!'); window.location='signup.php';</script>";
        exit();
    }

    // Check if username already exists
    $checkQuery = "SELECT id FROM customer WHERE fname = '$fname'";
    $checkResult = mysqli_query($con, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('Username already taken!'); window.location='signup.php';</script>";
        exit();
    }

    // Hash password securely
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $insertQuery = "INSERT INTO customer (fname, password, email, city, phone) 
                    VALUES ('$fname', '$hashedPassword', '$email', '$city', '$phone')";

    if (mysqli_query($con, $insertQuery)) {

        // Success → Redirect to login page
        header("Location: signin.php");
        exit();

    } else {
        echo "Error: " . mysqli_error($con);
    }
}

// Close connection
mysqli_close($con);
?>