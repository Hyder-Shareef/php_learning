<?php
try {
    $cn = new PDO("pgsql:host=localhost;port=5432;dbname=Leapstart", "postgres", "Hyder@321");
    $cn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $cid = $_GET['cid'];
    $cname = $_GET['cname'];
    $email = $_GET['email'];
    $age = $_GET['age'];
    $city = $_GET['city'];
    $state = $_GET['state'];

    $query = "INSERT INTO CUSTOMERS (cid, cname, email, age, city, state)
              VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $cn->prepare($query);
    $stmt->execute([$cid, $cname, $email, $age, $city, $state]);

    echo "Data inserted successfully";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>