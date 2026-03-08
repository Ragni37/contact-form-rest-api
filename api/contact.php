<?php
header("Content-Type: application/json");
require_once("../config.php");

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {

    // ✅ SAVE CONTACT (POST)
    case "POST":
        $data = json_decode(file_get_contents("php://input"));

        if(empty($data->full_name) || empty($data->email) || empty($data->phone) || empty($data->message)) {
            echo json_encode(["error" => "All fields are required"]);
            exit;
        }

        if(!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["error" => "Invalid email format"]);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO contacts (full_name, email, phone, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data->full_name, $data->email, $data->phone, $data->message]);

        echo json_encode(["success" => "Message saved successfully"]);
    break;

    // ✅ FETCH ALL CONTACTS (GET)
    case "GET":
        $stmt = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
        $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($contacts);
    break;

    // ✅ DELETE CONTACT
    case "DELETE":
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(["success" => "Deleted successfully"]);
    break;
}
?>