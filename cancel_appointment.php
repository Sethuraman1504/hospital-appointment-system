<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

if (isset($_GET['id'])) {
    $appointment_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Only allow the logged-in user to cancel their own appointment
    $stmt = $conn->prepare("UPDATE appointments SET status = 'Cancelled' WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $appointment_id, $user_id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: appointments.php");
        exit();
    } else {
        echo "Failed to cancel appointment.";
    }
} else {
    header("Location: appointments.php");
    exit();
}
?>
