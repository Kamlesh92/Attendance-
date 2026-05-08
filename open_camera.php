<?php
$output = shell_exec("python attendance_system.py 2>&1");
echo "<h3>Camera Output:</h3><pre>$output</pre>";
echo "<a href='index.php'>Back to Dashboard</a>";
?>