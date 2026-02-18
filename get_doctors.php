<?php
include 'db_connect.php';

header('Content-Type: application/json');

if(isset($_GET['specialization']) && !empty($_GET['specialization'])){
    // Sanitize input
    $specialization = $_GET['specialization'];

    // Use prepared statement to prevent SQL injection
    $query = "SELECT id, name FROM doctors WHERE specialization = ?";
    if($stmt = $conn->prepare($query)){
        $stmt->bind_param("s", $specialization);
        $stmt->execute();
        $result = $stmt->get_result();

        $doctors = [];
        while($row = $result->fetch_assoc()){
            $doctors[] = $row;
        }

        echo json_encode($doctors);
        $stmt->close();
    } else {
        // Query preparation failed
        echo json_encode([]);
    }
} else {
    // If no specialization is provided, return empty array
    echo json_encode([]);
}

$conn->close();
?>

