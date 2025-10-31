<?php
include 'db.php';
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $sid  = mysqli_real_escape_string($conn, $_POST['student_id']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $cgpa = floatval($_POST['cgpa']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);
  
   if (!preg_match('/^[0-9]{11}$/', $mobile)) {
        die("Error: Contact must be exactly 11 digits. <a href='register_student.php'>Go Back</a>");
    }

    // Validate CGPA
    if ($cgpa < 0 || $cgpa > 4.00) {
        die("Error: CGPA must be between 0.00 and 4.00. <a href='register_student.php'>Go Back</a>");
    }

    $sql = "INSERT INTO students (name, student_id, gender, department, cgpa, mobile, email, password)
            VALUES ('$name','$sid','$gender','$dept',$cgpa,'$mobile','$email','$pass')";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_students.php");
        $msg = "<p style='color:green;'>Student registered! <a href='login.php'>Login</a></p>";
    } else {
        $msg = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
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
      transition: 0.3s;
    }

    input:focus, select:focus {
      border-color: #74ebd5;
      box-shadow: 0 0 5px rgba(116, 235, 213, 0.5);
    }

    button {
      background-color: #74ebd5;
      border: none;
      padding: 12px;
      font-size: 16px;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #4dc0b5;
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
    <h2>Student Registration</h2>
    <div class="message"><?php echo $msg; ?></div>
    <form method="POST">
      <input type="text" name="name" placeholder="Name" required>
      <input type="text" name="student_id" placeholder="Student ID" required>
      <select name="gender" required>
        <option value="" disabled selected>Select Gender</option>
        <option>Male</option>
        <option>Female</option>
      </select>
      <input type="text" name="department" placeholder="Department" required>
      <input type="number" step="0.01" name="cgpa" placeholder="CGPA" required>
      <input type="text" name="mobile" placeholder="Mobile" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
  </div>
 
</body>
</html>



