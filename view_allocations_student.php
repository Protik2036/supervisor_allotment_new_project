<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    die("Access denied.");
}
include 'db.php';

$sid = intval($_SESSION['id']); // student DB id

$sql = "
SELECT a.id AS alloc_id,
       a.status,
       g.id AS group_id,
       t.name AS teacher_name,
       t.teacher_id AS teacher_code,
       t.designation
FROM groups g
JOIN allocations a ON a.group_id = g.id
JOIN teachers t ON a.teacher_id = t.id
WHERE g.member1_id=$sid OR g.member2_id=$sid OR g.member3_id=$sid OR g.member4_id=$sid
";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Allocation</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #74ebd5, #ACB6E5);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      text-align: center;
    }

    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      width: 100%;
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    .allocation {
      text-align: left;
      background: #f9f9f9;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .no-data {
      color: #ff0000;
      font-weight: bold;
    }

    a {
      display: inline-block;
      margin-top: 10px;
      text-decoration: none;
      padding: 10px 20px;
      background: #007bff;
      color: #fff;
      border-radius: 6px;
      transition: background 0.3s, transform 0.2s;
    }

    a:hover {
      background: #0056b3;
      transform: scale(1.03);
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>My Group Allocation</h2>
    <?php
    if ($res && mysqli_num_rows($res)>0) {
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<div class='allocation'>";
            echo "<strong>Group:</strong> {$row['group_id']}<br>";
            echo "<strong>Supervisor:</strong> {$row['teacher_code']} - {$row['teacher_name']} ({$row['designation']})<br>";
            echo "<strong>Status:</strong> {$row['status']}<br>";
            echo "</div>";
        }
    } else {
        echo "<p class='no-data'>No allocation found yet.</p>";
    }
    ?>
    <a href="dashboard_student.php">Back to Dashboard</a>
  </div>
</body>
</html>

