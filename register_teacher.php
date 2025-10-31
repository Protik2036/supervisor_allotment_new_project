<?php
include 'db.php';
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $tid   = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    $des   = mysqli_real_escape_string($conn, $_POST['designation']);
    $doj   = mysqli_real_escape_string($conn, $_POST['doj']);
    $dept  = mysqli_real_escape_string($conn, $_POST['department']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

   if (!preg_match('/^[0-9]{11}$/', $contact)) {
    die("Error: Contact must be exactly 11 digits.<a href='register_teacher.php'>Go Back</a>");
}

    $sql = "INSERT INTO teachers (name, teacher_id, designation, doj, department, contact, email, password)
            VALUES ('$name','$tid','$des','$doj','$dept','$contact','$email','$pass')";
    if (mysqli_query($conn, $sql)) {
    header("Location: view_teachers.php");
    $msg = "<p style='color:green;'>Teacher registered! <a href='login.php'>Login</a></p>";
    } else {
        $msg = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Teacher Registration</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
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
      max-width: 450px;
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
      border-color: #2575fc;
      box-shadow: 0 0 5px rgba(37, 117, 252, 0.5);
    }

    label {
      text-align: left;
      font-size: 14px;
      color: #333;
    }

    button {
      background-color: #2575fc;
      border: none;
      padding: 12px;
      font-size: 16px;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #1b5fd0;
    }

    .message {
      color: green;
      font-size: 14px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Teacher Registration</h2>
    <div class="message"><?php echo $msg; ?></div>
    <form method="POST">
      <input type="text" name="name" placeholder="Name" required>
      <input type="text" name="teacher_id" placeholder="Teacher ID (e.g., T001)" required>
      
      <label>Designation:</label>
      <select name="designation" required>
        <option value="" disabled selected>Select Designation</option>
        <option>Professor</option>
        <option>Associate Professor</option>
        <option>Assistant Professor</option>
        <option>Lecturer</option>
      </select>

      <label>Date of Joining:</label>
      <input type="date" name="doj" required>

      <input type="text" name="department" placeholder="Department" required>
      <input type="text" name="contact" placeholder="Contact Info" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
  </div>

</body>
</html>
