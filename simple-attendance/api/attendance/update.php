<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "Attendance.php";

$db   = (new Database())->getConnection();
$att  = new Attendance($db);
$data = json_decode(file_get_contents("php://input"));

if (empty($data->id)||empty($data->name)||empty($data->date)||empty($data->time_in)||empty($data->status)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"All fields required."]);
    exit();
}

$att->id       = $data->id;
$att->name     = $data->name;
$att->date     = $data->date;
$att->time_in  = $data->time_in;
$att->time_out = isset($data->time_out) ? $data->time_out : "";
$att->status   = $data->status;

if ($att->update()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","message"=>"Updated successfully."]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Failed to update."]);
}
?>
