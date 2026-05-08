<?php
include 'db_config.php';
if(isset($_POST['signup'])){
    $reg = $_POST['reg_no'];
    $name = $_POST['name'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO students_info (reg_no, name, password) VALUES ('$reg', '$name', '$pass')");
    echo "<script>alert('Signup Successful!'); window.location='login.php';</script>";
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <form method="POST">
        <h2>Student Signup</h2>
        <input type="text" name="reg_no" placeholder="Reg No (e.g. SRM001)" required>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup" class="btn">Register</button>
    </form>
</div>