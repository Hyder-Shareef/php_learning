<?php
$host = 'localhost';
$db = 'Leapstart';
$user = 'postgres';
$password = 'Hyder@321';

try {
    $dsn = "pgsql:host=$host;port=5432;dbname=$db";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM customers LIMIT 10");

    $table = "
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }

        .table-box {
            width: 90%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #007bff;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #eef5ff;
        }
    </style>

    <div class='table-box'>
        <table>
            <tr>
                <th>Cid</th>
                <th>Cname</th>
                <th>Email</th>
                <th>Age</th>
                <th>City</th>
                <th>State</th>
            </tr>
    ";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $table .= "<tr>";
        $table .= "<td>" . $row['cid'] . "</td>";
        $table .= "<td>" . $row['cname'] . "</td>";
        $table .= "<td>" . $row['email'] . "</td>";
        $table .= "<td>" . $row['age'] . "</td>";
        $table .= "<td>" . $row['city'] . "</td>";
        $table .= "<td>" . $row['state'] . "</td>";
        $table .= "</tr>";
    }

    $table .= "
        </table>
    </div>
    ";

    echo $table;

} catch (PDOException $e) {
    echo 'Query failed: ' . $e->getMessage();
}
?>