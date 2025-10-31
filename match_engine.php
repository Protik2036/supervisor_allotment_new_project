<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'coordinator') {
    die("Access denied. Only Coordinator can run allocation.");
}
include 'db.php';

$TEACHER_LIMIT = 2;

// Build current load (accepted or pending count)
$load_res = mysqli_query($conn,"
    SELECT teacher_id, COUNT(*) AS c
    FROM allocations
    WHERE status IN ('Pending','Accepted')
    GROUP BY teacher_id
");
$load = [];
while($r=mysqli_fetch_assoc($load_res)) {
    $load[$r['teacher_id']] = (int)$r['c'];
}

// Teacher order by designation (ranked)
$teacher_res = mysqli_query($conn,"
    SELECT id, designation
    FROM teachers
    ORDER BY FIELD(designation,'Professor','Associate Professor','Assistant Professor','Lecturer')
");
$teachers = [];
while($t=mysqli_fetch_assoc($teacher_res)) {
    $tid = (int)$t['id'];
    if (!isset($load[$tid])) $load[$tid] = 0;
    $teachers[] = $t;
}

// Groups by CGPA
$groups = mysqli_query($conn,"SELECT id FROM groups ORDER BY avg_cgpa DESC");

$new_allocs = 0;

while($g=mysqli_fetch_assoc($groups)) {
    $gid = (int)$g['id'];

    // skip if already allocated (unique constraint helps too)
    $chk = mysqli_query($conn,"SELECT 1 FROM allocations WHERE group_id=$gid LIMIT 1");
    if ($chk && mysqli_num_rows($chk)>0) continue;

    // preferences
    $prefs = mysqli_query($conn,"
        SELECT teacher_id FROM preferences
        WHERE group_id=$gid
        ORDER BY preference_order ASC
    ");
    $assigned = false;
    if ($prefs && mysqli_num_rows($prefs)>0) {
        while($p=mysqli_fetch_assoc($prefs)) {
            $tid = (int)$p['teacher_id'];
            if ($load[$tid] < $TEACHER_LIMIT) {
                mysqli_query($conn,"INSERT INTO allocations (group_id, teacher_id, status)
                                    VALUES ($gid, $tid, 'Pending')");
                $load[$tid]++;
                $assigned = true;
                $new_allocs++;
                break;
            }
        }
    }
    // fallback: next available teacher
    if (!$assigned) {
        foreach ($teachers as $t) {
            $tid = (int)$t['id'];
            if ($load[$tid] < $TEACHER_LIMIT) {
                mysqli_query($conn,"INSERT INTO allocations (group_id, teacher_id, status)
                                    VALUES ($gid, $tid, 'Pending')");
                $load[$tid]++;
                $new_allocs++;
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Allocation Complete</title>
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
      text-align: center;
    }

    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    p {
      font-size: 16px;
      color: #444;
    }

    a {
      display: inline-block;
      margin: 10px 5px;
      padding: 10px 20px;
      background: #007bff;
      color: #fff;
      text-decoration: none;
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
    <h2>Allocation Completed</h2>
    <p><?php echo $new_allocs; ?> new allocation(s) created.</p>
    <a href="coordinator_dashboard.php">Back to Dashboard</a>
    <a href="view_allocations_global.php">View All Allocations</a>
  </div>
</body>
</html>

