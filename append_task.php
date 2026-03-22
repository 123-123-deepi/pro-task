<?php
session_start();
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userId=$_POST['userId'];
    $username = $_POST['username'];
    $task_description = $_POST['task_description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = "SELECT username FROM task_lists WHERE username='$username'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    

    $sql = "INSERT INTO task_lists (userId, username, task_description , start_date, end_date)
            VALUES ('$userId','$username', '$task_description', '$start_date', '$end_date')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Task Assigned successfully.');
                window.location.href = 'admin_table.html';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
