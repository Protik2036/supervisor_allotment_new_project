<?php
session_start();
include 'db.php';

// optional filters
$where = "";
if (isset($_GET['group']) && ctype_digit($_GET['group'])) {
    $gid = (int)$_GET['group'];
    $where = "WHERE a.group_id=$gid";
} elseif (isset($_GET['teacher']) && ctype_digit($_GET['teacher'])) {
    $tid = (int)$_GET['teacher'];
    $where = "WHERE a.teacher_id=$tid";
}

function fetch_students(mysqli $conn, array $ids) {
    $ids = array_filter(array_map('intval',$ids));
    if (!$ids) return [];
    $in = implode(',',$ids);
    $sql = "SELECT id, student_id, name, cgpa FROM students WHERE id IN ($in)";
    $r = mysqli_query($conn,$sql);
    $out=[];
    while($row=mysqli_fetch_assoc($r)) {$out[$row['id']]=$row;}
    return $out;
}

$sql = "
SELECT a.status,
       g.id AS group_id,
       g.avg_cgpa,
       g.member1_id,g.member2_id,g.member3_id,g.member4_id,
       t.id AS teacher_db_id,
       t.teacher_id AS teacher_code,
       t.name AS teacher_name,
       t.designation
FROM allocations a
JOIN groups g ON a.group_id=g.id
JOIN teachers t ON a.teacher_id=t.id
$where
ORDER BY FIELD(a.status,'Pending','Accepted','Rejected'), g.avg_cgpa DESC
";
$res = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Allocations</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 20px;
      background: #f4f6f9;
      color: #333;
    }

    h2 {
      text-align: center;
      color: #444;
      margin-bottom: 20px;
    }

    p a {
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }

    p a:hover {
      text-decoration: underline;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #4CAF50;
      color: #fff;
      font-weight: 600;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #e8f5e9;
    }

    a {
      color: #007bff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .container {
      max-width: 1100px;
      margin: auto;
      background: #fff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .filters {
      text-align: center;
      margin-bottom: 10px;
      color: #444;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>All Group–Supervisor Allocations</h2>
  <p><a href="index.php">Home</a></p>

  <div class="filters">
    <?php if(isset($gid)) echo "<p>Filtered by Group $gid</p>"; ?>
    <?php if(isset($tid)) echo "<p>Filtered by Teacher DB ID $tid</p>"; ?>
  </div>

  <?php if($res && mysqli_num_rows($res)>0): ?>
  <table>
    <tr>
      <th>Group</th>
      <th>Members</th>
      <th>Avg CGPA</th>
      <th>Supervisor</th>
      <th>Status</th>
    </tr>
    <?php while($row=mysqli_fetch_assoc($res)): 
      $ids = [$row['member1_id'],$row['member2_id'],$row['member3_id'],$row['member4_id']];
      $st = fetch_students($conn,$ids);
    ?>
    <tr>
      <td>
        <?php echo $row['group_id']; ?><br>
        <a href="?group=<?php echo $row['group_id']; ?>">view group</a>
      </td>
      <td>
        <?php
          foreach($ids as $mid){
            if(isset($st[$mid])){
              echo $st[$mid]['student_id']." - ".$st[$mid]['name']." (".$st[$mid]['cgpa'].")<br>";
            } else {
              echo "<em>missing #$mid</em><br>";
            }
          }
        ?>
      </td>
      <td><?php echo $row['avg_cgpa']; ?></td>
      <td>
        <?php echo $row['teacher_code']." - ".$row['teacher_name']." (".$row['designation'].")"; ?>
        <br>
        <a href="?teacher=<?php echo $row['teacher_db_id']; ?>">view teacher</a>
      </td>
      <td><?php echo $row['status']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php else: ?>
  <p>No allocations found.</p>
  <?php endif; ?>
</div>

</body>
</html>
