<?php
// Connect to the database
$conn = mysqli_connect('localhost', 'root', 'aa27@4473', 'project');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$name = $_POST['name'];
$email = $_POST['mail'];
$password = $_POST['pass'];
$contact = $_POST['contact'];

// Prepare SQL statement to avoid SQL injection
$stmt = mysqli_prepare($conn, "INSERT INTO user (name, email, password, contact) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $contact);

// Execute and check
if (mysqli_stmt_execute($stmt)) {
    header('Location: INDEX.html'); // Redirect on success
    exit();
} else {
    echo "Error: " . mysqli_error($conn); // Show error if query fails
}

// Close connections
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
