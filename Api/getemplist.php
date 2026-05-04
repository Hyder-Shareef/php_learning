<?php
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

    $stmt = $pdo->query("SELECT * FROM emps");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = $e->getMessage();
}

header('Content-Type: application/json');
if ($error) {
    echo json_encode(['error' => $error]);
} else {
    echo json_encode($results);
}
?>