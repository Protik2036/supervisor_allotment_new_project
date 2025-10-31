<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    die("Access denied. <a href='login.php'>Login</a>");
}
include 'db.php';

$tid = intval($_SESSION['id']);

// helper get students
function students_for_group(mysqli $conn, $g) {
    $ids = [$g['member1_id'],$g['member2_id'],$g['member3_id'],$g['member4_id']];
    $in = implode(',', array_map('intval',$ids));
    $sql = "SELECT id, student_id, name, cgpa FROM students WHERE id IN ($in)";
    $r = mysqli_query($conn, $sql);
    $out=[];
    while($row=mysqli_fetch_assoc($r)) {$out[$row['id']]=$row;}
    return $out;
}

// Pending
$pq = "
SELECT a.id AS alloc_id, a.status, g.*
FROM allocations a
JOIN groups g ON a.group_id = g.id
WHERE a.teacher_id=$tid AND a.status='Pending'
ORDER BY g.avg_cgpa DESC
";
$pending = mysqli_query($conn, $pq);

// Accepted
$aq = "
SELECT a.id AS alloc_id, a.status, g.*
FROM allocations a
JOIN groups g ON a.group_id = g.id
WHERE a.teacher_id=$tid AND a.status='Accepted'
ORDER BY g.avg_cgpa DESC
";
$accepted = mysqli_query($conn, $aq);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #74ebd5, #ACB6E5);
      min-height: 100vh;
      padding: 20px;
      box-sizing: border-box;
    }

    .container {
      max-width: 1000px;
      margin: auto;
      background: #fff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .top-bar a {
      padding: 8px 15px;
      border-radius: 6px;
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s;
    }

    .view-alloc {
      background: #007bff;
    }

    .view-alloc:hover {
      background: #0056b3;
    }

    .logout {
      background: #dc3545;
    }

    .logout:hover {
      background: #b02a37;
    }

    h2, h3 {
      color: #333;
      text-align: center;
      margin-bottom: 15px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    table th, table td {
      padding: 10px;
      border: 1px solid #ccc;
      text-align: left;
      vertical-align: top;
    }

    table th {
      background: #007bff;
      color: #fff;
      text-align: center;
    }

    table tr:nth-child(even) {
      background: #f9f9f9;
    }

    .action-links a {
      color: #007bff;
      font-weight: bold;
      margin: 0 5px;
      transition: color 0.3s;
    }

    .action-links a:hover {
      color: #0056b3;
    }

    .no-data {
      color: red;
      font-weight: bold;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="top-bar">
      <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h2>
      <div>
        <a href="view_allocations_global.php" class="view-alloc">View All Allocations</a>
        <a href="logout.php" class="logout">Logout</a>
      </div>
    </div>

    <h3>Pending Allocations</h3>
    <?php if ($pending && mysqli_num_rows($pending)>0): ?>
      <table>
        <tr>
          <th>Group</th>
          <th>Avg CGPA</th>
          <th>Members</th>
          <th>Action</th>
        </tr>
        <?php while($g=mysqli_fetch_assoc($pending)): $st=students_for_group($conn,$g); ?>
        <tr>
          <td><?php echo $g['id']; ?></td>
          <td><?php echo $g['avg_cgpa']; ?></td>
          <td>
            <?php
              foreach([$g['member1_id'],$g['member2_id'],$g['member3_id'],$g['member4_id']] as $mid){
                if(isset($st[$mid])){
                  echo $st[$mid]['student_id']." - ".$st[$mid]['name']." (".$st[$mid]['cgpa'].")<br>";
                } else {
                  echo "<em>missing #$mid</em><br>";
                }
              }
            ?>
          </td>
          <td class="action-links">
            <a href="teacher_action.php?id=<?php echo $g['alloc_id']; ?>&action=accept">Accept</a> |
            <a href="teacher_action.php?id=<?php echo $g['alloc_id']; ?>&action=reject">Reject</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p class="no-data">No pending allocations.</p>
    <?php endif; ?>

    <h3>Accepted Groups</h3>
    <?php if ($accepted && mysqli_num_rows($accepted)>0): ?>
      <table>
        <tr>
          <th>Group</th>
          <th>Avg CGPA</th>
          <th>Members</th>
        </tr>
        <?php while($g=mysqli_fetch_assoc($accepted)): $st=students_for_group($conn,$g); ?>
        <tr>
          <td><?php echo $g['id']; ?></td>
          <td><?php echo $g['avg_cgpa']; ?></td>
          <td>
            <?php
              foreach([$g['member1_id'],$g['member2_id'],$g['member3_id'],$g['member4_id']] as $mid){
                if(isset($st[$mid])){
                  echo $st[$mid]['student_id']." - ".$st[$mid]['name']." (".$st[$mid]['cgpa'].")<br>";
                } else {
                  echo "<em>missing #$mid</em><br>";
                }
              }
            ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p class="no-data">No accepted groups yet.</p>
    <?php endif; ?>
  </div>
</body>
</html>
