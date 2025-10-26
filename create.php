<?php
require 'db.php';

$message = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];


    $stmt = $conn->prepare("INSERT INTO myemployees (name,email,department,salary) VALUES (?,?,?,?)");
    $stmt->bind_param("sssd",$name,$email,$department,$salary);

    if($stmt->execute()){
        header("Location: index.php");
        exit();
    }else{
        $message = 'Error: ' . $stmt->error;
    }
}

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Add Employee</h2>


<form method="post">


     <input type="text" name="name" placeholder="Name" class="form-control mb-2" required>
     <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
     <input type="text" name="department" placeholder="Department" class="form-control mb-2">
     <input type="number" step="0.01" name="salary" placeholder="Salary" class="form-control mb-2">
     <button type="submit" class="btn btn-primary" >Save</button>
     <a href="index.php" class="btn btn-secondary" >Back</a>
     
</form>

<p class="text-danger" ><?= $message ?></p>
    
</body>
</html>