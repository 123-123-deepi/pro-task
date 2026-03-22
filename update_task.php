<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate and get inputs
    $Id = isset($_POST['TaskId']) ? intval($_POST['TaskId']) : null;
    $status = isset($_POST['status']) ? $_POST['status'] : null;
    // Update the task status
    $sql = "UPDATE task_lists SET status = '$status' WHERE Id = '$Id'";
    
    // Debugging: Log the query
    error_log("SQL Query: $sql");

    $result = mysqli_query($conn, $sql);

    if ($result ) {
        echo "<script>
                alert('Status updated successfully.');
                window.location.href = 'staff_table.html';
              </script>";
    } else {
        echo "<script>
                alert('Error updating status or no matching record found: " . mysqli_error($conn) . "');
                window.location.href = 'staff_table.html';
              </script>";
    }
}

$conn->close();
?>
