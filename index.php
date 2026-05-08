<?php
session_start();
include 'db_config.php';
if(!isset($_SESSION['reg_no'])) header("Location: login.php");
$reg = $_SESSION['reg_no'];
$student = $conn->query("SELECT * FROM students_info WHERE reg_no='$reg'")->fetch_assoc();
$logs = $conn->query("SELECT * FROM attendance_records WHERE reg_no='$reg' ORDER BY date DESC");
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Welcome, <?php echo $student['name']; ?></h2>
    <div class="stats">
        <p><b>Present Hours:</b> <?php echo $student['total_hours_present']; ?></p>
        <p><b>Absent Hours:</b> <?php echo $student['total_hours_absent']; ?></p>
    </div>
    <a href="open_camera.php" class="btn" style="background:green;">Mark Attendance</a>
    <h3>Recent Logs</h3>
    <table>
        <tr><th>Date</th><th>Punch In</th><th>Status</th></tr>
        <?php while($row = $logs->fetch_assoc()){ echo "<tr><td>{$row['date']}</td><td>{$row['punch_in']}</td><td>{$row['status']}</td></tr>"; } ?>
    </table>
</div>