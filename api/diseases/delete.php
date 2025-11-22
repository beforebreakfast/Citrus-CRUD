<?php
header("Access-Control-Allow-Origin: *");
header("Content-type: application/json; charset=utf-8");
include '../db.php';

$data = json_decode(file_get_contents("php://input"));

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    echo json_encode(array("status" => "error", "message" => "Invalid request method"));
    die();
}

if (!isset($data->diseases_id)) {
    echo json_encode(array("status" => "error", "message" => "Missing diseases_id"));
    die();
}

try {
    $stmt = $dbh->prepare("DELETE FROM diseases WHERE diseases_id = ?");
    $stmt->bindParam(1, $data->diseases_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo json_encode(array("status" => "ok"));
    } else {
        echo json_encode(array("status" => "error", "message" => "Delete failed"));
    }

    $dbh = null;

} catch (PDOException $e) {
    echo json_encode(array("status" => "error", "message" => $e->getMessage()));
    die();
}
?>
