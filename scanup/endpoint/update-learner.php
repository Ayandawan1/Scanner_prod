<?php
include("../conn/conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $learnerID = intval($_POST['learner_id']);
    $LRN = trim($_POST['lrn']);
    $lastName = trim($_POST['last_name']);
    $firstName = trim($_POST['first_name']);
    $middleName = trim($_POST['middle_name']);
    $learnerLevel = trim($_POST['grade_level']);
    $learnerSection = trim($_POST['grade_section']);
    $guardianName = trim($_POST['guardian_name']);
    $contactNumber = trim($_POST['contact_number']);
    $currentPhoto = trim($_POST['current_photo'] ?? ''); // existing photo URL

    // REQUIRED FIELDS ONLY
    if ($learnerID > 0 && $LRN !== '' && $lastName !== '' && $firstName !== '' && $learnerLevel !== '') {

        try {
            // Handle photo upload (only JPG)
            $photoFilename = '';
            if (isset($_FILES['learner_photo']) && $_FILES['learner_photo']['error'] === 0) {
                $fileType = strtolower(pathinfo($_FILES['learner_photo']['name'], PATHINFO_EXTENSION));
                if ($fileType === 'jpg' || $fileType === 'jpeg') {
                    $photoFilename = $LRN . '.jpg';
                    $targetDir = "../img/";

                    // Ensure the folder exists
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }

                    // Move uploaded file
                    move_uploaded_file($_FILES['learner_photo']['tmp_name'], $targetDir . $photoFilename);
                } else {
                    echo "<script>
                        alert('Only JPG images are allowed for the photo!');
                        window.location.href='http://localhost/masterlist.php';
                    </script>";
                    exit();
                }

            } elseif ($currentPhoto) {
                // Keep existing photo if no new file uploaded
                $photoFilename = basename($currentPhoto);
            }

            // Update database
            $stmt = $conn->prepare("
                UPDATE tbl_learner SET
                    lrn = :lrn,
                    last_name = :last_name,
                    first_name = :first_name,
                    middle_name = :middle_name,
                    grade_level = :grade_level,
                    grade_section = :grade_section,
                    guardian_name = :guardian_name,
                    contact_number = :contact_number
                WHERE learner_id = :learner_id
            ");

            $stmt->execute([
                ':learner_id' => $learnerID,
                ':lrn' => $LRN,
                ':last_name' => $lastName,
                ':first_name' => $firstName,
                ':middle_name' => $middleName,
                ':grade_level' => $learnerLevel,
                ':grade_section' => $learnerSection,
                ':guardian_name' => $guardianName,
                ':contact_number' => $contactNumber
            ]);

            header("Location: http://localhost/masterlist.php");
            exit();

        } catch (PDOException $e) {
            echo "Error updating learner: " . $e->getMessage();
        }

    } else {
        echo "<script>
            alert('Please fill in required fields!');
            window.location.href = 'http://localhost/masterlist.php';
        </script>";
    }
}
?>
