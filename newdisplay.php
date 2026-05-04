<?php
$host = 'localhost';
$db = 'Leapstart';
$user = 'postgres';
$password = 'Hyder@321';

try {
    $dsn = "pgsql:host=$host;port=5432;dbname=$db";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM emps ");

    echo "<table border='1'>";
    echo "<tr>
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
        echo "<tr>";
        echo "<td>" . $row['empno'] . "</td>";
        echo "<td>" . $row['ename'] . "</td>";
        echo "<td>" . $row['job'] . "</td>";
        echo "<td>" . $row['salary'] . "</td>";
        echo "<td>" . $row['joindate'] . "</td>";
        echo "<td>" . $row['deptno'] . "</td>";
        echo "<td>" . $row['comm'] . "</td>";
        echo "<td>" . $row['mgr'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";

} catch (PDOException $e) {
    echo "Query failed: " . $e->getMessage();
}
?>