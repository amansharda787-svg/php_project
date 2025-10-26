<?php

require 'db.php';
$result = $conn->query("SELECT * FROM myemployees ORDER BY id DESC ");

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">


<h2>Employee Management System</h2>

<a href="create.php" class="btn btn-success mb-3">Add Employee</a>


<table class="table table-bordered table-striped" >
       
      

       <tr>

       <th>ID</th>
       <th>Name</th>
       <th>Email</th>
       <th>Department</th>
       <th>salary</th>
       <th>Actions</th>

       </tr>


      <?php while($row = $result->fetch_assoc()): ?>
       <tr>

         <td><?= $row['id'] ?></td>
         <td><?= $row['name'] ?></td>
         <td><?= $row['email'] ?></td>
         <td><?= $row['department'] ?></td>
         <td><?= $row['salary'] ?></td>
         <td>
            <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" >Edit</a>
            <a href="delete.php?id=<?= $row['id']?>"class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
         </td>

       </tr>
    <?php endwhile; ?>
      
</table>



    
</body>
</html>