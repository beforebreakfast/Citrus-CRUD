<?php
header("Access-Control-Allow-Origin: *");
header("Content-type: application/json; charset=utf-8");
include '../db.php';
try {
    $user = 'root';
    $pass = '';
    $dbh = new PDO('mysql:host=localhost;dbname=citrus_db', $user, $pass);

    $diseases = array();

    foreach ($dbh->query('SELECT * FROM diseases') as $row) {
        array_push($diseases, array(
            'diseases_id'  => $row['diseases_id'],
            'diseases_en'  => $row['diseases_en'],
            'diseases_th'  => $row['diseases_th'],
        ));
    }

    echo json_encode($diseases);
    $dbh = null;

} catch (PDOException $e) {
    print "Error!: " . $e->getMessage() . "<br/>";
    die();
}
?>
