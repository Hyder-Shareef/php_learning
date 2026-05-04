<?php
$host = 'localhost';
$db = 'Leapstart';
$user = 'postgres';
$password = 'Hyder@321';

try {
    $dsn = "pgsql:host=$host;port=5432;dbname=$db";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM emps LIMIT 10");

    $table = "<table border='1'>";
    $table .= "<tr>
                <th>Emp No</th>
                <th>Name</th>
                <th>Job</th>
                <th>Salary</th>
                <th>Join Date</th>
                <th>Department</th>
                <th>Commission</th>
                <th>Manager</th>
                <th>Email</th>
              </tr>";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $table .= "<tr>";
        $table .= "<td>" . $row['empno'] . "</td>";
        $table .= "<td>" . $row['ename'] . "</td>";
        $table .= "<td>" . $row['job'] . "</td>";
        $table .= "<td>" . $row['salary'] . "</td>";
        $table .= "<td>" . $row['joindate'] . "</td>";
        $table .= "<td>" . $row['deptno'] . "</td>";
        $table .= "<td>" . $row['comm'] . "</td>";
        $table .= "<td>" . $row['mgr'] . "</td>";
        $table .= "<td>" . $row['email'] . "</td>";
        $table .= "</tr>";
    }

    $table .= "</table>";

    echo $table;

} catch (PDOException $e) {
    echo "Query failed: " . $e->getMessage();
}
?>