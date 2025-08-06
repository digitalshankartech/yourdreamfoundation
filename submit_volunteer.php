<?php
// Database connection
$servername = "localhost";
$username = "sdbbin_yourdream";
$password = "${cr^IM)tj[#";
$dbname = "sdbbin_yourdream2024";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $skills = $_POST['skills'];
    $message = $_POST['message'];

    // Insert data into the database
    $sql = "INSERT INTO volunteers (name, email, phone, address, skills, message) VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $name, $email, $phone, $address, $skills, $message);

    if ($stmt->execute()) {
        echo "Volunteer data submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
