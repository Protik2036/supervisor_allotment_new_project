<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    die("Access denied.");
}
include 'db.php';

$success = false;
$group_id_new = null;
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sids = [
        trim($_POST['member1']),
        trim($_POST['member2']),
        trim($_POST['member3']),
        trim($_POST['member4'])
    ];

    if (in_array('', $sids, true)) {
        $msg = "<p style='color:red;'>All 4 Student IDs required.</p>";
    } else {
        $esc = array_map(function($v) use ($conn) {
            return "'" . mysqli_real_escape_string($conn, $v) . "'";
        }, $sids);
        $in = implode(',', $esc);

        $sql = "SELECT id, student_id, cgpa FROM students WHERE student_id IN ($in)";
        $res = mysqli_query($conn, $sql);

        $map = [];
        $total = 0;
        while ($r = mysqli_fetch_assoc($res)) {
            $map[$r['student_id']] = $r;
            $total += $r['cgpa'];
        }

        if (count($map) === 4) {
            $avg = $total / 4;
            $insert = sprintf(
                "INSERT INTO groups (member1_id, member2_id, member3_id, member4_id, avg_cgpa)
                 VALUES (%d,%d,%d,%d,%.2f)",
                $map[$sids[0]]['id'], $map[$sids[1]]['id'],
                $map[$sids[2]]['id'], $map[$sids[3]]['id'], $avg
            );
            if (mysqli_query($conn, $insert)) {
                $success = true;
                $group_id_new = mysqli_insert_id($conn);
                $msg = "<p style='color:green;'>Group created! Your Group ID: <strong>$group_id_new</strong>.</p>";
            } else {
                $msg = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
            }
        } else {
            $msg = "<p style='color:red;'>Invalid Student IDs. Check & try again.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Group</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #74ebd5, #ACB6E5);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      transition: border 0.3s, box-shadow 0.3s;
    }

    input:focus {
      border-color: #2575fc;
      box-shadow: 0 0 5px rgba(37, 117, 252, 0.5);
      outline: none;
    }

    button {
      background-color: #2575fc;
      border: none;
      padding: 12px;
      font-size: 16px;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background-color: #1b5fd0;
    }

    a {
      color: #2575fc;
      text-decoration: none;
      font-size: 14px;
    }

    a:hover {
      text-decoration: underline;
    }

    .message {
      color: red;
      margin-bottom: 10px;
      font-size: 14px;
    }

    .next-links a {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Create Group</h2>
    <div class="message"><?php echo $msg; ?></div>

    <?php if ($success): ?>
      <p class="next-links"><a href="dashboard_student.php">Back to Dashboard</a></p>
      <p class="next-links">Next: <a href="submit_preferences.php?gid=<?php echo $group_id_new; ?>">Submit Preferences for this group</a></p>
    <?php else: ?>
      <form method="POST">
        <input type="text" name="member1" placeholder="Member 1 Student ID" required>
        <input type="text" name="member2" placeholder="Member 2 Student ID" required>
        <input type="text" name="member3" placeholder="Member 3 Student ID" required>
        <input type="text" name="member4" placeholder="Member 4 Student ID" required>
        <button type="submit">Create Group</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>

