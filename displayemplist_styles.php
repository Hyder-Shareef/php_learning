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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leapstart Database Results</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-1: #0f172a;
            --bg-2: #1e293b;
            --card: rgba(255, 255, 255, 0.08);
            --card-border: rgba(255, 255, 255, 0.18);
            --text: #f8fafc;
            --muted: #cbd5e1;
            --accent: #38bdf8;
            --accent-2: #0ea5e9;
            --success-bg: rgba(34, 197, 94, 0.12);
            --success-border: rgba(34, 197, 94, 0.3);
            --error-bg: rgba(239, 68, 68, 0.12);
            --error-border: rgba(239, 68, 68, 0.3);
            --shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            --radius: 20px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            color: var(--text);
            background:
                radial-gradient(circle at top left, #1d4ed8 0%, transparent 30%),
                radial-gradient(circle at bottom right, #0f766e 0%, transparent 30%),
                linear-gradient(135deg, var(--bg-1), var(--bg-2));
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .hero-text h1 {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: -0.03em;
        }

        .hero-text p {
            color: var(--muted);
            font-size: 1rem;
            max-width: 650px;
            line-height: 1.6;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: #bae6fd;
            padding: 10px 16px;
            border-radius: 999px;
            font-size: 0.92rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            flex-wrap: wrap;
        }

        .panel-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .panel-header span {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        thead {
            background: rgba(255, 255, 255, 0.06);
        }

        th {
            text-align: left;
            padding: 18px 20px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #bae6fd;
            font-weight: 700;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        td {
            padding: 16px 20px;
            color: #e2e8f0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 0.96rem;
        }

        tbody tr {
            transition: background 0.25s ease, transform 0.25s ease;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        tbody tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.025);
        }

        .state {
            margin-top: 20px;
            padding: 18px 20px;
            border-radius: 16px;
            font-size: 0.98rem;
            line-height: 1.6;
        }

        .empty {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: #bbf7d0;
        }

        .error {
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: #fecaca;
        }

        .footer-note {
            margin-top: 16px;
            color: var(--muted);
            font-size: 0.9rem;
            text-align: right;
        }

        @media (max-width: 768px) {
            body {
                padding: 24px 14px;
            }

            .panel-header {
                padding: 18px;
            }

            th, td {
                padding: 14px 16px;
            }

            .hero-text h1 {
                font-size: 2rem;
            }

            .hero-text p {
                font-size: 0.95rem;
            }
        }

        ::-webkit-scrollbar {
            height: 10px;
            width: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 999px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero">
            <div class="hero-text">
                <h1>Leapstart Database Results</h1>
                <p>Preview employee records from your PostgreSQL database in a cleaner, modern dashboard-style table.</p>
            </div>
            <div class="badge">
                <span>PostgreSQL</span>
                <span>•</span>
                <span>emps table</span>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="state error">
                <strong>Query failed:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php elseif (empty($results)): ?>
            <div class="state empty">
                No records found in the table.
            </div>
        <?php else: ?>
            <div class="panel">
                <div class="panel-header">
                    <h2>Employee Records</h2>
                    <span>Showing first <?php echo count($results); ?> rows</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <?php foreach (array_keys($results[0]) as $column): ?>
                                    <th><?php echo htmlspecialchars($column); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $row): ?>
                                <tr>
                                    <?php foreach ($row as $value): ?>
                                        <td><?php echo htmlspecialchars((string)$value); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="footer-note">
                Live data fetched from Leapstart database.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>