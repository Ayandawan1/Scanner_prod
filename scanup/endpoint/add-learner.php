<?php
include("../conn/conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Trim inputs
    $lastName = trim($_POST['last_name'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $middleName = trim($_POST['middle_name'] ?? '');
    $learnerGrade = trim($_POST['grade_level'] ?? '');
    $learnerSection = trim($_POST['grade_section'] ?? '');
    $guardianName = trim($_POST['guardian_name'] ?? '');
    $contactNumber = trim($_POST['contact_number'] ?? '');
    $lrn = trim($_POST['lrn'] ?? '');

    if ($lastName && $firstName && $learnerGrade && $learnerSection && $lrn) {
        try {
            // Handle photo upload (only JPG)
            $photoFilename = '';
            if(isset($_FILES['learner_photo']) && $_FILES['learner_photo']['error'] === 0){
                $ext = strtolower(pathinfo($_FILES['learner_photo']['name'], PATHINFO_EXTENSION));

                if($ext === 'jpg' || $ext === 'jpeg') {
                    $photoFilename = $lrn . '.jpg';
                    $targetDir = "../img/";

                    // Ensure folder exists
                    if(!is_dir($targetDir)){
                        mkdir($targetDir, 0755, true);
                    }

                    move_uploaded_file($_FILES['learner_photo']['tmp_name'], $targetDir . $photoFilename);
                } else {
                    echo "<script>
                        alert('Only JPG images are allowed for the photo!');
                        window.location.href='http://localhost/masterlist.php';
                    </script>";
                    exit();
                }
            }

            // Insert into database
            $stmt = $conn->prepare("
                INSERT INTO tbl_learner 
                (lrn, last_name, first_name, middle_name, grade_level, grade_section, guardian_name, contact_number)
                VALUES (:lrn, :last_name, :first_name, :middle_name, :grade_level, :grade_section, :guardian_name, :contact_number)
            ");
            
            $stmt->bindParam(":lrn", $lrn, PDO::PARAM_STR); 
            $stmt->bindParam(":last_name", $lastName, PDO::PARAM_STR);
            $stmt->bindParam(":first_name", $firstName, PDO::PARAM_STR);
            $stmt->bindParam(":middle_name", $middleName, PDO::PARAM_STR);   
            $stmt->bindParam(":grade_level", $learnerGrade, PDO::PARAM_STR);
            $stmt->bindParam(":grade_section", $learnerSection, PDO::PARAM_STR);
            $stmt->bindParam(":guardian_name", $guardianName, PDO::PARAM_STR);
            $stmt->bindParam(":contact_number", $contactNumber, PDO::PARAM_STR);

            $stmt->execute();

            header("Location: http://localhost/masterlist.php");
            exit();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

    } else {
        echo "<script>
            alert('Please fill in all required fields!');
            window.location.href='http://localhost/masterlist.php';
        </script>";
    }
}
?>
