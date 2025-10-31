<!DOCTYPE html>
<html>
<head>
  <title>SSAMS - Supervisor Allocation</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: url('juimage.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
    }

    .overlay {
      background: rgba(0, 0, 0, 0.5);
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    h1 {
      color: #fff;
      margin-bottom: 30px;
      font-size: 2rem;
    }

    a {
      display: inline-block;
      margin: 10px;
      padding: 12px 25px;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      transition: background 0.3s, transform 0.2s;
      font-size: 16px;
    }

    a:hover {
      background: #0056b3;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <div class="overlay">
    <h1>Welcome to IIT Project Group Formation App</h1>
    <a href="register_student.php">Student Register</a>
    <a href="register_teacher.php">Teacher Register</a>
    <a href="login.php">Student / Teacher Login</a>
    <a href="view_students.php">Students</a>
    <a href="view_teachers.php">Teachers</a>
    <a href="coordinator_login.php">Coordinator Login</a>
    <a href="view_allocations_global.php">All Allocations</a>
  </div>
</body>
</html>