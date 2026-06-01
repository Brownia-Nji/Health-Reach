<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registrationsystem"; // Replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get hospital ID from query string
$id = intval($_GET['id']);

// Delete query
$deleteQuery = "DELETE FROM hospitals WHERE id = $id";

if ($conn->query($deleteQuery) === TRUE) {
    echo "Hospital deleted successfully!";
} else {
    echo "Error: " . $conn->error;
}

// Close the connection
$conn->close();

// Redirect back to admin panel
header("Location: admin_panel.php");
exit;
?>
