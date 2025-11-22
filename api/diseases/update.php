<?php
header("Access-Control-Allow-Origin: *");
header("Content-type: application/json; charset=utf-8");
include '../db.php';

$data = json_decode(file_get_contents("php://input"));

if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
    echo json_encode(array("status" => "error", "message" => "Invalid request method"));
    die();
}

if (!isset($data->diseases_id) || !isset($data->diseases_en) || !isset($data->diseases_th)) {
    echo json_encode(array("status" => "error", "message" => "Missing fields"));
    die();
}

try {
    $stmt = $dbh->prepare("
        UPDATE diseases 
        SET diseases_en = ?, diseases_th = ?
        WHERE diseases_id = ?
    ");

    $stmt->bindParam(1, $data->diseases_en);
    $stmt->bindParam(2, $data->diseases_th);
    $stmt->bindParam(3, $data->diseases_id);

    if ($stmt->execute()) {
        echo json_encode(array("status" => "ok"));
    } else {
        echo json_encode(array("status" => "error", "message" => "Update failed"));
    }

    $dbh = null;

} catch (PDOException $e) {
    echo json_encode(array("status" => "error", "message" => $e->getMessage()));
    die();
}
?>
