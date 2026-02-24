<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SCAN-UP Smart Check-In & Attendance Network through Unified Portal</title>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
    * { margin:0; padding:0; font-family: 'Poppins', sans-serif; }
    body {
        background: linear-gradient(to bottom, rgba(255,255,255,0.15), rgba(0,0,0,0.15)),
                    radial-gradient(at top center, rgba(255,255,255,0.4), rgba(0,0,0,0.4) 120%) #989898;
        background-blend-mode: multiply,multiply;
        background-attachment: fixed;
        background-size: cover;
    }
    .main { display:flex; justify-content:center; align-items:center; height:91.5vh; }
    .attendance-container { height:90%; width:90%; border-radius:20px; padding:40px; background-color: rgba(255,255,255,0.8);}
    .attendance-container > div { box-shadow: rgba(0,0,0,0.24) 0px 3px 8px; border-radius:10px; padding:30px; }
    .attendance-container > div:last-child { width:64%; margin-left:auto; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand ml-4" href="#">SCAN-UP</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item active"><a class="nav-link" href="./index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="./masterlist.php">List of Learners</a></li>
        </ul>
    </div>
</nav>

<div class="main">
<div class="attendance-container row">

    <!-- QR Scanner -->
    <div class="qr-container col-4">
        <div class="scanner-con">
            <h5 class="text-center">Scan your QR Code here for your attendance</h5>
            <video id="interactive" class="viewport" width="100%"></video>
            <hr>
            <label class="btn btn-secondary btn-block mt-2">
                Upload QR Image
                <input type="file" id="qr-upload" accept="image/*" hidden>
            </label>
        </div>

        <div class="qr-detected-container" style="display:none;">
            <form action="./endpoint/add-attendance.php" method="POST">
                <h4 class="text-center">Learner QR Detected!</h4>
                <input type="hidden" id="detected-qr-code" name="qr_code">
                <button type="submit" class="btn btn-dark form-control mt-3">Submit Attendance</button>
            </form>
        </div>
    </div>

    <!-- Attendance List -->
    <div class="attendance-list col-8">
        <h4>List of Present Learners</h4>
        <div class="table-container table-responsive">
            <table class="table text-center table-sm" id="attendanceTable">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th><th>Last Name</th><th>First Name</th>
                        <th>Middle Name</th><th>Grade</th><th>Section</th>
                        <th>Time In</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                include('./conn/conn.php');
                $stmt = $conn->prepare("SELECT * FROM tbl_attendance LEFT JOIN tbl_learner ON tbl_learner.learner_id = tbl_attendance.learner_id");
                $stmt->execute();
                foreach($stmt->fetchAll() as $row): ?>
                    <tr>
                        <td><?= $row["attendance_id"] ?></td>
                        <td><?= $row["last_name"] ?></td>
                        <td><?= $row["first_name"] ?></td>
                        <td><?= $row["middle_name"] ?></td>
                        <td><?= $row["grade_level"] ?></td>
                        <td><?= $row["grade_section"] ?></td>
                        <td><?= $row["time_in"] ?></td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="deleteAttendance(<?= $row['attendance_id'] ?>)">X</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

<!-- Instascan -->
<script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
<!-- jsQR for uploaded QR images -->
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>

<script>
let scanner;

// Start camera scanner
function startScanner(){
    scanner = new Instascan.Scanner({ video: document.getElementById('interactive') });
    scanner.addListener('scan', function(content){
        $("#detected-qr-code").val(content);
        $(".qr-detected-container").show();
        $(".scanner-con").hide();
        scanner.stop();
    });

    Instascan.Camera.getCameras().then(function(cameras){
        if(cameras.length>0){ scanner.start(cameras[0]); }
        else { alert('No cameras found'); }
    }).catch(function(e){ alert('Camera access error: ' + e); });
}

document.addEventListener('DOMContentLoaded', startScanner);

// Delete attendance
function deleteAttendance(id){
    if(confirm("Do you want to remove this attendance?")){
        window.location="./endpoint/delete-attendance.php?attendance="+id;
    }
}

// Auto-refresh table
setInterval(()=>{ $("#attendanceTable tbody").load(location.href + " #attendanceTable tbody>*",""); },5000);

// Scan uploaded QR image
document.getElementById('qr-upload').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = function(){
        const img = new Image();
        img.src = reader.result;
        img.onload = function(){
            const canvas = document.createElement('canvas');
            canvas.width = img.width;
            canvas.height = img.height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img,0,0);
            const imageData = ctx.getImageData(0,0,canvas.width,canvas.height);
            const code = jsQR(imageData.data, canvas.width, canvas.height);
            if(code){
                $("#detected-qr-code").val(code.data);
                $(".qr-detected-container").show();
                $(".scanner-con").hide();
            } else {
                alert("No QR code detected in uploaded image.");
            }
        }
    };
    reader.readAsDataURL(file);
});
</script>

</body>
</html>
