<?php
include 'db_connect.php';

header('Content-Type: application/json');

if(isset($_GET['doctor_id']) && !empty($_GET['doctor_id'])){
    $doctor_id = intval($_GET['doctor_id']);

    // Fetch all hospitals associated with the selected doctor using hospital_doctors mapping
    $query = "SELECT h.id, h.name 
              FROM hospitals h
              INNER JOIN hospital_doctors hd ON hd.hospital_id = h.id
              WHERE hd.doctor_id = ?";

    if($stmt = $conn->prepare($query)){
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $hospitals = [];
        while($row = $result->fetch_assoc()){
            $hospitals[] = $row;
        }

        echo json_encode($hospitals);
        $stmt->close();
    } else {
        // If query preparation fails, return empty array
        echo json_encode([]);
    }
} else {
    // If no doctor_id provided, return empty array
    echo json_encode([]);
}

$conn->close();
?>
