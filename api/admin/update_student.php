<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) || empty($input['id'])) {
    echo json_encode(["success" => false, "message" => "Missing student ID"]);
    exit;
}

$id = intval($input['id']);
$action = isset($input['action']) ? $input['action'] : '';

if ($action === 'deactivate') {
    $stmt = $conn->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Student deactivated"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to deactivate student"]);
    }
    $stmt->close();
}
elseif ($action === 'update') {
    if (!isset($input['full_name'], $input['email'], $input['matric_no'])) {
        echo json_encode(["success" => false, "message" => "Missing update data"]);
        exit;
    }

    $full_name = $input['full_name'];
    $email = $input['email'];
    $matric_no = $input['matric_no'];

    $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, matric_no = ? WHERE id = ?");
    $stmt->bind_param("sssi", $full_name, $email, $matric_no, $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Student updated"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update student"]);
    }
    $stmt->close();
}
else {
    echo json_encode(["success" => false, "message" => "Invalid action"]);
}

$conn->close();
?>
