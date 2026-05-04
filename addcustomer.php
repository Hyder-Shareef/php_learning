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
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>Error</title>
      <style>
        body {
          margin: 0;
          font-family: Arial, sans-serif;
          background: #f4f7fb;
          display: flex;
          align-items: center;
          justify-content: center;
          min-height: 100vh;
        }
        .box {
          width: 100%;
          max-width: 420px;
          background: #fff;
          padding: 28px;
          border-radius: 14px;
          box-shadow: 0 8px 24px rgba(0,0,0,0.12);
          text-align: center;
        }
        h2 {
          color: #c62828;
          margin-bottom: 10px;
        }
        p {
          color: #444;
        }
        a {
          display: inline-block;
          margin-top: 16px;
          padding: 10px 16px;
          background: #0077cc;
          color: white;
          text-decoration: none;
          border-radius: 8px;
        }
      </style>
    </head>
    <body>
      <div class="box">
        <h2>Error</h2>
        <p><?php echo htmlspecialchars($message); ?></p>
        <a href="customer_form.html">Go Back</a>
      </div>
    </body>
    </html>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Success</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f7fb;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    .box {
      width: 100%;
      max-width: 420px;
      background: #fff;
      padding: 28px;
      border-radius: 14px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
      text-align: center;
    }

    h2 {
      color: #1b8f3a;
      margin-bottom: 10px;
    }

    p {
      color: #444;
      margin-bottom: 18px;
    }

    a {
      display: inline-block;
      padding: 10px 16px;
      background: #0077cc;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      margin: 6px;
    }

    a:hover {
      background: #005fa3;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Customer saved successfully</h2>
    <p>Data inserted into the database.</p>
    <a href="customer_form.html">Add Another Customer</a>
  </div>
</body>
</html>