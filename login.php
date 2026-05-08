<?php
session_start();
include 'db_config.php';
if(isset($_POST['login'])){
    $reg = $_POST['reg_no'];
    $res = $conn->query("SELECT * FROM students_info WHERE reg_no='$reg'");
    $user = $res->fetch_assoc();
    if($user && password_verify($_POST['password'], $user['password'])){
        $_SESSION['reg_no'] = $reg;
        header("Location: index.php");
    } else { echo "Invalid Credentials"; }
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <form method="POST">
        <h2>Student Login</h2>
        <input type="text" name="reg_no" placeholder="Reg No" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" class="btn">Login</button>
    </form>
</div>