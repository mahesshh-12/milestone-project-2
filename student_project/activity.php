<?php
include 'db.php';

// Insert Employee
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $salary = $_POST['salary'];

    $conn->query("INSERT INTO employees(name, salary) VALUES('$name', '$salary')");
}

// Update Employee
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $salary = $_POST['salary'];

    $conn->query("UPDATE employees SET salary='$salary' WHERE id='$id'");
}

// Fetch Logs
$logs = $conn->query("SELECT * FROM logs");

// Fetch View Data
$report = $conn->query("SELECT * FROM daily_report");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Audit Logging System</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { width: 80%; margin: auto; background: white; padding: 20px; }
        input, button { padding: 8px; margin: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid black; padding: 8px; }
        h2 { color: blue; }
    </style>
</head>
<body>

<div class="container">

<h2>Add Employee</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="number" name="salary" placeholder="Salary" required>
    <button name="add">Add</button>
</form>

<h2>Update Employee Salary</h2>
<form method="POST">
    <input type="number" name="id" placeholder="Employee ID" required>
    <input type="number" name="salary" placeholder="New Salary" required>
    <button name="update">Update</button>
</form>

<h2>Logs (Trigger Output)</h2>
<table>
<tr><th>ID</th><th>Action</th><th>Employee</th><th>Time</th></tr>
<?php while($row = $logs->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['log_id']; ?></td>
<td><?php echo $row['action']; ?></td>
<td><?php echo $row['emp_name']; ?></td>
<td><?php echo $row['time']; ?></td>
</tr>
<?php } ?>
</table>

<h2>Daily Report (View)</h2>
<table>
<tr><th>Date</th><th>Action</th><th>Employee</th></tr>
<?php while($row = $report->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['action']; ?></td>
<td><?php echo $row['emp_name']; ?></td>
</tr>
<?php } ?>
</table>

</div>

</body>
</html>