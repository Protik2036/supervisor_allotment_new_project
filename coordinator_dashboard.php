<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'coordinator') {
    die("Access denied. <a href='coordinator_login.php'>Login</a>");
}
include 'db.php';

$ts = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM students"));
$tt = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM teachers"));
$tg = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM groups"));
$as = mysqli_query($conn,"SELECT status, COUNT(*) AS c FROM allocations GROUP BY status");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Coordinator Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      color: #333;
    }

    .container {
      max-width: 900px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #444;
      margin-bottom: 20px;
    }

    h3 {
      margin-top: 30px;
      color: #555;
    }

    p {
      font-size: 16px;
      margin: 8px 0;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    th, td {
      padding: 12px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background: #4CAF50;
      color: white;
    }

    tr:nth-child(even) {
      background: #f9f9f9;
    }

    tr:hover {
      background: #e8f5e9;
    }

    a {
      display: inline-block;
      margin: 10px 5px 0;
      padding: 10px 20px;
      text-decoration: none;
      color: #fff;
      background: #007bff;
      border-radius: 5px;
      transition: background 0.3s, transform 0.2s;
      font-size: 14px;
    }

    a:hover {
      background: #0056b3;
      transform: scale(1.05);
    }

    .stats {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      margin-top: 20px;
      gap: 10px;
    }

    .stat-card {
      background: #f7f9fc;
      flex: 1 1 calc(33% - 20px);
      padding: 15px;
      text-align: center;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      font-weight: bold;
    }

    @media (max-width: 600px) {
      .stat-card {
        flex: 1 1 100%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Coordinator Dashboard</h2>
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>.</p>

    <div class="stats">
      <div class="stat-card">Total Students: <?php echo $ts['c']; ?></div>
      <div class="stat-card">Total Teachers: <?php echo $tt['c']; ?></div>
      <div class="stat-card">Total Groups: <?php echo $tg['c']; ?></div>
    </div>

    <h3>Allocation Status</h3>
    <table>
      <tr>
        <th>Status</th>
        <th>Count</th>
      </tr>
      <?php while($r=mysqli_fetch_assoc($as)): ?>
      <tr>
        <td><?php echo $r['status']; ?></td>
        <td><?php echo $r['c']; ?></td>
      </tr>
      <?php endwhile; ?>
    </table>

    <p>
      <a href="match_engine.php">Run Allocation Engine</a>
      <a href="view_allocations_global.php">View All Allocations</a>
      <a href="logout.php">Logout</a>
    </p>
  </div>
</body>
</html>

