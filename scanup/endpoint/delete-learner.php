<?php
include('../conn/conn.php');

if (isset($_GET['learner'])) {
    $learner = $_GET['learner'];

    try {
        // Prepare the DELETE statement with parameter binding
        $stmt = $conn->prepare("DELETE FROM tbl_learner WHERE learner_id = :learner_id");
        $stmt->bindParam(':learner_id', $learner, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "
                <script>
                    alert('Learner deleted successfully!');
                    window.location.href = '../masterlist.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Failed to delete learner!');
                    window.location.href = '../masterlist.php';
                </script>
            ";
        }

    } catch (PDOException $e) {
        echo "
            <script>
                alert('Error: " . $e->getMessage() . "');
                window.location.href = '../masterlist.php';
            </script>
        ";
    }
} else {
    // Redirect if no learner ID provided
    header('Location: ../masterlist.php');
    exit();
}
?>
