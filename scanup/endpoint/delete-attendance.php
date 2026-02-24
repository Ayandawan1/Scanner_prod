<?php
include('../conn/conn.php');

if (isset($_GET['attendance'])) {
    $attendanceID = $_GET['attendance'];

    try {
        // Use prepared statement with parameter binding
        $stmt = $conn->prepare("DELETE FROM tbl_attendance WHERE attendance_id = :attendance_id");
        $stmt->bindParam(':attendance_id', $attendanceID, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Attendance deleted successfully!');
                    window.location.href = 'http://localhost/index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Failed to delete attendance!');
                    window.location.href = 'http://localhost/index.php';
                  </script>";
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "<script>
            alert('No attendance ID provided!');
            window.location.href = 'http://localhost/index.php';
          </script>";
}
?>
