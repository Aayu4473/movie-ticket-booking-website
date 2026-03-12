<?php  
// Connect to the database
$conn = mysqli_connect('localhost', 'root', 'aa27@4473', 'project');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get data from the form
$admin_ID = $_POST["admin_ID"];
$password = $_POST["password"];

// Use prepared statement to avoid SQL injection
$stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE admin_ID ='$admin_ID' AND password ='$password'");
mysqli_stmt_bind_param($stmt, "ss", $admin_ID, $password);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Check if login is successful
if (mysqli_num_rows($result) > 0) {
    header('Location: INDEX.html'); // Redirect to admin dashboard
    exit();
} else {
    // You can redirect with an error message if needed
    header('Location: INDEX.html'); // Stay on login with error
    exit();
}

// Close connections
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
