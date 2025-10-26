<?php

require 'db.php';

if(!isset($_GET['id'])) die('id missing');

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM myemployees WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();

if(!$emp) die('Employee not found!');



if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("UPDATE myemployees SET name=?, email=?, department=?, salary=? WHERE id=? ");
    $stmt->bind_param("sssdi", $name, $email, $department, $salary, $id);



    if($stmt->execute()){
        header("Location: index.php");
        exit();
    } else {
        echo "update failed: " . $stmt->error;
    }


}




?>




<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Edit Employee</h2>
    <form method="post">
        <input type="text" name="name" value="<?= $emp['name'] ?>"  class="form-control mb-2" required>
        <input type="email" name="email"  value="<?= $emp['email'] ?>"   class="form-control mb-2" required>
        <input type="text" name="department"  value="<?= $emp['department'] ?>"   class="form-control mb-2">
        <input type="number" step="0.01" name="salary"  value="<?= $emp['salary'] ?>"   class="form-control mb-2">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</body>
</html>