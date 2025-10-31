<?php
include 'db.php';
$teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Teachers</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            color: #333;
        }

        .container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            margin: auto;
        }

        h2 {
            text-align: center;
            color: #444;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #e8f5e9;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: white;
            background: #4CAF50;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        a:hover {
            background: #388E3C;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>All Registered Teachers</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Teacher ID</th>
            <th>Designation</th>
            <th>Date of Joining</th>
            <th>Department</th>
            <th>Contact</th>
            <th>Email</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($teachers)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['teacher_id'] ?></td>
            <td><?= $row['designation'] ?></td>
            <td><?= $row['doj'] ?></td>
            <td><?= $row['department'] ?></td>
            <td><?= $row['contact'] ?></td>
            <td><?= $row['email'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="index.php">Back to Home</a>
</div>

</body>
</html>
