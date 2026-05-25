<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Attendance.php";

$db  = (new Database())->getConnection();
$att = new Attendance($db);
$att->id = isset($_GET["id"]) ? $_GET["id"] : null;

if (!$att->id) { http_response_code(400); echo json_encode(["status"=>"error","message"=>"Missing ID."]); exit(); }

if ($att->readOne()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","data"=>[
        "id"=>$att->id,"name"=>$att->name,"date"=>$att->date,
        "time_in"=>$att->time_in,"time_out"=>$att->time_out,"status"=>$att->status
    ]]);
} else {
    http_response_code(404);
    echo json_encode(["status"=>"error","message"=>"Record not found."]);
}
?>
