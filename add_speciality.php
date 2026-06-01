<?php
session_start();
if (!isset($_SESSION['staff_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $specialty_name = $_POST['specialty_name'];

    $conn = new mysqli("localhost", "root", "", "hospital_management");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO specialties (name) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $specialty_name);

    if ($stmt->execute()) {
        echo "Specialty added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header('Location: staff_dashboard.php');
    exit();
}
?>
