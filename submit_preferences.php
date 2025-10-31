<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    die("Access denied.");
}
include 'db.php';

$msg = "";
$group_id = isset($_GET['gid']) ? intval($_GET['gid']) : null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $group_id = intval($_POST['group_id']);
    $t1 = trim($_POST['teacher1']);
    $t2 = trim($_POST['teacher2']);
    $t3 = trim($_POST['teacher3']);

    // collect non-empty codes
    $codes = array_values(array_filter([$t1,$t2,$t3], fn($v) => $v !== ''));

    if (!$codes) {
        $msg = "<p style='color:red;'>At least 1 teacher code required.</p>";
    } else {
        // lookup teacher db ids
        $esc = array_map(function($v) use ($conn) {
            return "'" . mysqli_real_escape_string($conn, $v) . "'";
        }, $codes);
        $in = implode(',', $esc);

        $sql = "SELECT id, teacher_id FROM teachers WHERE teacher_id IN ($in)";
        $res = mysqli_query($conn, $sql);
        $map = [];
        while ($r = mysqli_fetch_assoc($res)) {
            $map[$r['teacher_id']] = $r['id'];
        }

        // insert
        $order = 1;
        $errors = [];
        foreach ($codes as $code) {
            if (!isset($map[$code])) { $errors[] = $code; continue; }
            $tid_db = $map[$code];
            $ins = "INSERT INTO preferences (group_id, teacher_id, preference_order)
                    VALUES ($group_id, $tid_db, $order)";
            if (!mysqli_query($conn, $ins)) {
                $errors[] = "$code (DB error)";
            }
            $order++;
        }

        if (empty($errors)) {
            $msg = "<p style='color:green;'>Preferences submitted!</p>";
        } else {
            $msg = "<p style='color:red;'>Some failed: ".implode(', ',$errors)."</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Supervisor Preferences</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #74ebd5, #ACB6E5);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 30px;
    }

    .container {
      background: #fff;
      padding: 25px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 600px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    .message {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }

    ul {
      padding-left: 20px;
      margin-bottom: 20px;
    }

    ul li {
      margin: 5px 0;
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
      border-color: #007bff;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
      outline: none;
    }

    button {
      background: #007bff;
      color: #fff;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
    }

    button:hover {
      background: #0056b3;
      transform: scale(1.03);
    }

    a {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Submit Supervisor Preferences</h2>
    <div class="message"><?php echo $msg; ?></div>

    <?php
    // show teacher list to help user pick codes
    $tres = mysqli_query($conn, "SELECT teacher_id, name, designation FROM teachers ORDER BY teacher_id ASC");
    if ($tres && mysqli_num_rows($tres)>0) {
        echo "<p><strong>Available Teachers:</strong></p><ul>";
        while ($t = mysqli_fetch_assoc($tres)) {
            echo "<li>{$t['teacher_id']} - {$t['name']} ({$t['designation']})</li>";
        }
        echo "</ul>";
    }
    ?>

    <form method="POST">
      <input type="number" name="group_id" placeholder="Group ID" value="<?php echo $group_id ? $group_id : ''; ?>" required>
      <input type="text" name="teacher1" placeholder="1st Choice (Teacher Code e.g., T001)" required>
      <input type="text" name="teacher2" placeholder="2nd Choice (Optional)">
      <input type="text" name="teacher3" placeholder="3rd Choice (Optional)">
      <button type="submit">Submit Preferences</button>
    </form>
    <p><a href="dashboard_student.php">Back</a></p>
  </div>
</body>
</html>
