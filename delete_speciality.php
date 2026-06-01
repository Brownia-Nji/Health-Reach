<?php
session_start();
if (!isset($_SESSION['staff_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    $specialty_id = $_GET['id'];

    $conn = new mysqli("localhost", "root", "", "hospital_management");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "DELETE FROM specialties WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $specialty_id);

    if ($stmt->execute()) {
        echo "Specialty deleted successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header('Location: staff_dashboard.php');
    exit();
}
?>
