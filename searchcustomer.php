<?php
$host = 'localhost';
$db = 'Leapstart';
$user = 'postgres';
$password = 'Hyder@321';

$message = '';
$customer = null;
$cid = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid = trim($_POST['cid'] ?? '');

    if ($cid === '') {
        $message = 'Please enter Customer ID.';
    } elseif (!ctype_digit($cid)) {
        $message = 'Customer ID must be a number.';
    } else {
        try {
            $dsn = "pgsql:host=$host;port=5432;dbname=$db";
            $pdo = new PDO($dsn, $user, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("SELECT * FROM customers WHERE cid = :cid");
            $stmt->bindValue(':cid', (int)$cid, PDO::PARAM_INT);
            $stmt->execute();

            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$customer) {
                $message = 'No customer found with this ID.';
            }
        } catch (PDOException $e) {
            $message = 'Query failed: ' . $e->getMessage();
        }
    }
} else {
    $message = 'Invalid request.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Result</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #eaf4ff, #f8fbff);
            color: #333;
        }

        .container {
            width: 85%;
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        .message {
            text-align: center;
            color: #d63384;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0d6efd;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f7f9fc;
        }

        tr:hover {
            background: #e9f3ff;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #0d6efd;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
        }

        .back-btn:hover {
            background: #0b5ed7;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Customer Search Result</h1>

        <?php if ($message !== ''): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($customer): ?>
            <table>
                <tr>
                    <th>Cid</th>
                    <th>Cname</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>City</th>
                    <th>State</th>
                </tr>
                <tr>
                    <td><?php echo htmlspecialchars($customer['cid']); ?></td>
                    <td><?php echo htmlspecialchars($customer['cname']); ?></td>
                    <td><?php echo htmlspecialchars($customer['email']); ?></td>
                    <td><?php echo htmlspecialchars($customer['age']); ?></td>
                    <td><?php echo htmlspecialchars($customer['city']); ?></td>
                    <td><?php echo htmlspecialchars($customer['state']); ?></td>
                </tr>
            </table>
        <?php endif; ?>

        <a href="searchcustomer.html" class="back-btn">Back</a>
    </div>
</body>
</html>