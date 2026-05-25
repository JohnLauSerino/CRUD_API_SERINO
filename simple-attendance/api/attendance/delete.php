<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "Attendance.php";

$db   = (new Database())->getConnection();
$att  = new Attendance($db);
$data = json_decode(file_get_contents("php://input"));

if (empty($data->id)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"ID required."]);
    exit();
}

$att->id = $data->id;
if ($att->delete()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","message"=>"Deleted successfully."]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Failed to delete."]);
}
?>
