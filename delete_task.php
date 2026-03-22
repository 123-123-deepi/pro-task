<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['task_id'])) {
        $task_id = $_POST['task_id'];
        
        $sql = "DELETE FROM task_lists WHERE id='$task_id'";

        if ($conn->query($sql) === TRUE) {
            echo "<script>
                alert('Task deleted successfully.');
                window.location.href = 'admin_table.html';
              </script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Error: Task ID is not set. <a href='admin_table.html'>Go back</a>";
    }
}
?>
