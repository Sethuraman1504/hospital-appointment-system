<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // ✅ Make sure user_id exists in session
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        die("Error: User not logged in. Please log in first.");
    }

    // Collect form data safely
    $fullname       = $_POST['fullname'] ?? '';
    $email          = $_POST['email'] ?? '';
    $phone          = $_POST['phone'] ?? '';
    $service        = $_POST['service'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $doctor_id      = $_POST['doctor'] ?? null;
    $date           = $_POST['date'] ?? '';
    $time           = $_POST['time'] ?? '';
    $wheelchair     = isset($_POST['wheelchair']) ? 1 : 0;
    $latitude       = !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null;
    $longitude      = !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null;

    // ✅ Correct INSERT query
    $stmt = $conn->prepare("
        INSERT INTO appointments 
        (user_id, fullname, email, phone, doctor_id, service, specialization, appointment_date, appointment_time, wheelchair, latitude, longitude) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    // Check SQL prepare
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    // Bind params
    $stmt->bind_param(
        "isssissssidd",
        $user_id,
        $fullname,
        $email,
        $phone,
        $doctor_id,
        $service,
        $specialization,
        $date,
        $time,
        $wheelchair,
        $latitude,
        $longitude
    );

    if ($stmt->execute()) {
        echo "<script>alert('Appointment booked successfully!'); window.location='appointments.php';</script>";
    } else {
        echo "<script>alert('Failed to book appointment: " . $stmt->error . "'); window.location='dashboard.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
