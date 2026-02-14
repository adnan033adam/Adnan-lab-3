<?php
include 'db_connection.php';

$department = "";

if (isset($_GET['department'])) {
    $department = $_GET['department'];
}

$sql = "SELECT * FROM students";

if (!empty($department)) {
    $sql .= " WHERE department = '$department'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Filter Students</title>
</head>
<body>

<h2>Filter Students by Department</h2>

<form method="GET">
    <input type="text" name="department" placeholder="Enter department">
    <button type="submit">Filter</button>
</form>

<br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Student Number</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Department</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['student_number']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['department']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No students found</td></tr>";
}

$conn->close();
?>

</table>

</body>
</html>
