<?php
session_start();
include 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM coordinators WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['role'] = 'coordinator';
            $_SESSION['id']   = $row['id'];
            $_SESSION['name'] = $row['name'];
            header("Location: coordinator_dashboard.php");
            exit;
        } else {
            $msg = "<p style='color:red;'>Invalid password!</p>";
        }
    } else {
        $msg = "<p style='color:red;'>Coordinator not found!</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Coordinator Login</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 350px;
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
      display: inline-block;
      margin-top: 10px;
      text-decoration: none;
      color: #2575fc;
      font-size: 14px;
    }

    a:hover {
      text-decoration: underline;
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
    <h2>Coordinator Login</h2>
    <div class="message"><?php echo $msg; ?></div>
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <p><a href="index.php">Back</a></p>
  </div>

</body>
</html>
