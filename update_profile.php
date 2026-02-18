<?php
session_start();
include 'db_connect.php';

$response = ['status' => 'error', 'message' => 'Invalid request'];

if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'User not logged in';
    echo json_encode($response);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $dob      = trim($_POST['dob'] ?? '');
    $address  = trim($_POST['address'] ?? '');

    if ($username === '' || $email === '') {
        $response['message'] = 'Username and Email are required';
        echo json_encode($response);
        exit;
    }

    $profile_image = '';

    // Handle profile image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg','jpeg','png','gif'];
        if (!in_array($ext, $allowed_ext)) {
            $response['message'] = 'Invalid image format';
            echo json_encode($response);
            exit;
        }

        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        // Use unique name to avoid overwriting
        $file_name = 'profile_' . $user_id . '_' . time() . '.' . $ext;
        $target_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_path)) {
            $profile_image = $file_name; // store filename only
        } else {
            $response['message'] = 'Failed to upload image';
            echo json_encode($response);
            exit;
        }
    }

    // Update DB
    if ($profile_image) {
        $stmt = $conn->prepare("UPDATE users SET username=?, phone=?, email=?, dob=?, address=?, profile_image=? WHERE id=?");
        $stmt->bind_param("ssssssi", $username, $phone, $email, $dob, $address, $profile_image, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, phone=?, email=?, dob=?, address=? WHERE id=?");
        $stmt->bind_param("sssssi", $username, $phone, $email, $dob, $address, $user_id);
    }

    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'Profile updated successfully';
        if ($profile_image) $response['profile_image'] = 'uploads/' . $profile_image;
    } else {
        $response['message'] = 'Database update failed';
    }

    $stmt->close();
}

echo json_encode($response);
$conn->close();
?>
