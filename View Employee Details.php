<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "hr";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM vw_employee_details";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>HR Employee View</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Employee Details (SQL View)</h2>

<table>
    <tr>
        <th>Employee ID</th>
        <th>Name</th>
        <th>Job Title</th>
        <th>Employment Date</th>
        <th>Manager Name</th>
        <th>Department</th>
        <th>Location</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['employee_id']."</td>";
            echo "<td>".$row['employee_name']."</td>";
            echo "<td>".$row['job_title']."</td>";
            echo "<td>".$row['employment_date']."</td>";
            echo "<td>".$row['manager_name']."</td>";
            echo "<td>".$row['department_name']."</td>";
            echo "<td>".$row['location']."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No records found</td></tr>";
    }

    $conn->close();
    ?>
</table>

</body>
</html>