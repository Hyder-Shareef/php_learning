<?php
if(isset($_GET['token']) ) {
    $tn = $_GET['token'];
    $host = 'localhost';
    $db = 'Leapstart';
    $user = 'postgres';
    $password = 'Hyder@321';

$results = [];
$error = '';

try {
    $dsn = "pgsql:host=$host;port=5432;dbname=$db";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     $qry = "SELECT count(*) as cnt FROM tokens WHERE token = '$tn'";
    $x=$pdo->query($qry)->fetch(PDO::FETCH_ASSOC);
    echo $x["cnt"];
    if($x["cnt"] == 1){
            $stmt = $pdo->query("SELECT * FROM emps");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
if ($error) {
    echo json_encode(['error' => $error]);
} else {
    echo json_encode($results);
        echo "invalid token";
        exit();
    }
    
} catch (PDOException $e) {
    $error = $e->getMessage();
}


}
}
else{ 
    echo "token is missing";
}
?>