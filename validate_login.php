<?php
session_start();
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$admin_id = $data['admin_id'];
$password = $data['password'];

// Hardcoded credentials (Replace with database check)
if ($admin_id === "" && $password === "") {
    $_SESSION['loggedin'] = true;
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>
