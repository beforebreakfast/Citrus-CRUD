<?php
header("Access-Control-Allow-Origin: *");
header("Content-type: application/json; charset=utf-8");
include '../db.php';

$data = json_decode(file_get_contents("php://input"));

if($_SERVER['REQUEST_METHOD']  !== 'POST'){
    echo json_encode(array("status" => "error"));
    die();
}

try {
    $stmt = $dbh->prepare("INSERT INTO diseases (diseases_en, diseases_th) VALUES (?, ?)");
    $stmt->bindParam(1, $data->diseases_en);
    $stmt->bindParam(2, $data->diseases_th);

    if ($stmt->execute()) {
        echo json_encode(array("status"=>"ok"));
    } else {
        echo json_encode(array("status"=>"error"));

    }
    
    $dbh = null;

} catch (PDOException $e) {
    print "Error!: " . $e->getMessage() . "<br/>";
    die();
}
?>
