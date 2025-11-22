<?php
header("Access-Control-Allow-Origin: *");
header("Content-type: application/json; charset=utf-8");
include '../db.php';
try {
    $stmt = $dbh->prepare("SELECT * FROM diseases where diseases_id = ?");
    $stmt->execute([$_GET['diseases_id']]);
    foreach ($stmt as $row) {
        $diseases = array(
            'diseases_id'  => $row['diseases_id'],
            'diseases_en'  => $row['diseases_en'],
            'diseases_th'  => $row['diseases_th'],
        );
        echo json_encode($diseases);
        break;
    }
    $dbh = null;

} catch (PDOException $e) {
    print "Error!: " . $e->getMessage() . "<br/>";
    die();
}
?>
