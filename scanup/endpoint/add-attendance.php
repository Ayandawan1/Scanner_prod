<?php
include("../conn/conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['qr_code'])) {

        $qrCode = $_POST['qr_code'];

        // Find learner by QR (LRN)
        $selectStmt = $conn->prepare("SELECT learner_id FROM tbl_learner WHERE lrn = :lrn");
        $selectStmt->bindParam(":lrn", $qrCode, PDO::PARAM_STR);

        if ($selectStmt->execute()) {
            $result = $selectStmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                $learnerID = $result["learner_id"];
                $timeIn = date("Y-m-d H:i:s");

                // Optional: check if already logged today
                $checkStmt = $conn->prepare("SELECT COUNT(*) FROM tbl_attendance WHERE learner_id = :learner_id AND DATE(time_in) = CURDATE()");
                $checkStmt->bindParam(":learner_id", $learnerID, PDO::PARAM_INT);
                $checkStmt->execute();
                $count = $checkStmt->fetchColumn();

                if ($count > 0) {
                    echo "<script>alert('Attendance already logged for today!'); window.location.href='http://localhost/index.php';</script>";
                    exit();
                }

                // Insert attendance
                try {
                    $stmt = $conn->prepare("INSERT INTO tbl_attendance (learner_id, time_in) VALUES (:learner_id, :time_in)");
                    $stmt->bindParam(":learner_id", $learnerID, PDO::PARAM_INT);
                    $stmt->bindParam(":time_in", $timeIn, PDO::PARAM_STR);
                    $stmt->execute();

                    header("Location: http://localhost/index.php");
                    exit();
                } catch (PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }

            } else {
                echo "<script>alert('No learner found for this QR code!'); window.location.href='http://localhost/index.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Failed to execute the query.'); window.location.href='http://localhost/index.php';</script>";
            exit();
        }

    } else {
        echo "<script>alert('Please fill in all fields!'); window.location.href='http://localhost/index.php';</script>";
        exit();
    }

} else {
    echo "<script>alert('Invalid request method!'); window.location.href='http://localhost/index.php';</script>";
    exit();
}
?>
