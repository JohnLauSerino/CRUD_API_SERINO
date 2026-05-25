<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Attendance.php";

$db   = (new Database())->getConnection();
$att  = new Attendance($db);
$stmt = $att->readAll();
$num  = $stmt->rowCount();
$arr  = [];

if ($num > 0) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arr[] = [
            "id"       => $row["id"],
            "name"     => $row["name"],
            "date"     => $row["date"],
            "time_in"  => $row["time_in"],
            "time_out" => $row["time_out"],
            "status"   => $row["status"]
        ];
    }
}
http_response_code(200);
echo json_encode(["status" => "success", "total" => $num, "data" => $arr]);
?>
