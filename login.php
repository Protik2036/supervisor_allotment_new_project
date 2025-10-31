<?php
session_start();
include 'db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role']; // student | teacher
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass  = $_POST['password'];

    $table = ($role === 'student') ? 'students' : 'teachers';
    $sql = "SELECT * FROM $table WHERE email='$email' LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);
        if (password_verify($pass, $row['password'])) {
            $_SESSION['role'] = $role;
            $_SESSION['id']   = $row['id'];
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard_{$role}.php");
            exit;
        } else {
            $msg = "<p style='color:red;'>Invalid password.</p>";
        }
    } else {
        $msg = "<p style='color:red;'>Account not found.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #ff9966 0%, #ff5e62 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background-color: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .container h2 {
      margin-bottom: 20px;
      color: #333;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input, select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      outline: none;
      transition: border 0.3s, box-shadow 0.3s;
    }

    input:focus, select:focus {
      border-color: #ff5e62;
      box-shadow: 0 0 5px rgba(255, 94, 98, 0.5);
    }

    button {
      background-color: #ff5e62;
      border: none;
      padding: 12px;
      font-size: 16px;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #e14e52;
    }

    .message {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Login</h2>
    <div class="message"><?php echo $msg; ?></div>
    <form method="POST">
      <select name="role" required>
        <option value="student">Student</option>
        <option value="teacher">Teacher</option>
      </select>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>

</body>
</html>

