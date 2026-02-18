<?php
include 'db_connect.php';

header('Content-Type: application/json');

if(isset($_GET['doctor_id']) && !empty($_GET['doctor_id'])){
    $doctor_id = intval($_GET['doctor_id']);

    $query = "SELECT h.id, h.hospital_name AS name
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
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}

$conn->close();
?>
