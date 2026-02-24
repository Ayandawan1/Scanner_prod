<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SCAN-UP Smart Check-In & Attendance Network through Unified Portal</title>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
* { margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
body {
    background: linear-gradient(to bottom, rgba(255,255,255,0.15) 0%, rgba(0,0,0,0.15) 100%), 
                radial-gradient(at top center, rgba(255,255,255,0.40) 0%, rgba(0,0,0,0.40) 120%) #989898;
    background-blend-mode: multiply,multiply;
    background-attachment: fixed;
    background-repeat: no-repeat;
    background-size: cover;
}
.main { display: flex; justify-content: center; align-items: center; height: 91.5vh; }
.learner-container {
    height: 90%;
    width: 90%;
    border-radius: 20px;
    padding: 40px;
    background-color: rgba(255, 255, 255, 0.8);
}
.learner-container > div {
    box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    border-radius: 10px;
    padding: 30px;
    height: 100%;
}
.title { display: flex; justify-content: space-between; align-items: center; }
table.dataTable thead th { text-align: center; }

/* Floating Scroll Buttons */
.scroll-btn {
    position: fixed;
    right: 40px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: #343a40;
    color: white;
    font-size: 20px;
    cursor: pointer;
    z-index: 9999;
    opacity: 0.8;
    display: none; /* hidden by default */
}
.scroll-btn:hover { opacity: 1; }
.scroll-btn.up { bottom: 120px; }
.scroll-btn.down { bottom: 70px; }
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
            <li class="nav-item"><a class="nav-link" href="./index.php">Home</a></li>
            <li class="nav-item active"><a class="nav-link" href="./masterlist.php">List of Learners</a></li>
        </ul>
    </div>
</nav>

<div class="main">
    <div class="learner-container">
        <div class="learner-list">
            <div class="title">
                <h4>List of Learners</h4>
                <button class="btn btn-dark" data-toggle="modal" data-target="#addLearnerModal">Add Learner</button>
            </div>
            <hr>
            <div class="table-container table-responsive">
                <table class="table text-center table-sm" id="learnerTable">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Last Name</th>
                            <th>First Name</th>
                            <th>Middle Name</th>
                            <th>Grade</th>
                            <th>Section</th>
                            <th style="display:none">Guardian</th>
                            <th style="display:none">Contact</th>
                            <th>LRN</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    include ('./conn/conn.php');
                    $stmt = $conn->prepare("SELECT * FROM tbl_learner");
                    $stmt->execute();
                    $result = $stmt->fetchAll();
                    foreach ($result as $row):
                        $learnerID = $row["learner_id"];
                        $lastName = $row["last_name"];
                        $firstName = $row["first_name"];
                        $middleName = $row["middle_name"];
                        $learnerGrade = $row["grade_level"];
                        $learnerSection = $row["grade_section"];
                        $guardianName = $row["guardian_name"];
                        $contactNumber = $row["contact_number"];
                        $LRN = $row["lrn"];
                        $photoUrl = "http://localhost/img/".$LRN.".jpg";
                    ?>
                        <tr>
                            <th id="learnerID-<?= $learnerID ?>"><?= $learnerID ?></th>
                            <td id="lastName-<?= $learnerID ?>"><?= $lastName ?></td>
                            <td id="firstName-<?= $learnerID ?>"><?= $firstName ?></td>
                            <td id="middleName-<?= $learnerID ?>"><?= $middleName ?></td>
                            <td id="learnerGrade-<?= $learnerID ?>"><?= $learnerGrade ?></td>
                            <td id="learnerSection-<?= $learnerID ?>"><?= $learnerSection ?></td>
                            <td id="guardianName-<?= $learnerID ?>"style="display:none"><?= $guardianName ?></td>
                            <td id="contactNumber-<?= $learnerID ?>"style="display:none"><?= $contactNumber ?></td>
                            <td id="LRN-<?= $learnerID ?>"><?= $LRN ?></td>
                            <td>
                                <div class="action-button">
    <!-- QR Code Button -->
    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#qrCodeModal<?= $learnerID ?>">
        <img src="https://cdn-icons-png.flaticon.com/512/1341/1341632.png" width="16">
    </button>

    <!-- QR Modal -->
    <div class="modal fade" id="qrCodeModal<?= $learnerID ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= $firstName ?>'s QR Code</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= $LRN ?>" width="300">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

   <!-- Show ID PDF Button -->
        <button class="btn btn-info btn-sm" title="View/Print ID">
            <a href="./learner-id.php?id=<?= $learnerID ?>" target="_blank" style="color: white; text-decoration: none;">
                <img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png" width="16"> <!-- Man icon -->
            </a>
        </button>




    <!-- Update Button -->
    <button class="btn btn-secondary btn-sm" onclick="updateLearner(<?= $learnerID ?>, '<?= $photoUrl ?>')">&#128393;</button>

    <!-- Delete Button -->
    <button class="btn btn-danger btn-sm" onclick="deleteLearner(<?= $learnerID ?>)">&#10006;</button>
</div>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Learner Modal -->
<div class="modal fade" id="addLearnerModal" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Learner</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                <form action="./endpoint/add-learner.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group"><label>Last Name:</label><input type="text" class="form-control" name="last_name" required></div>
                    <div class="form-group"><label>First Name:</label><input type="text" class="form-control" name="first_name" required></div>
                    <div class="form-group"><label>Middle Name:</label><input type="text" class="form-control" name="middle_name"></div>
                    <div class="form-group"><label>Grade:</label><input type="text" class="form-control" name="grade_level" required></div>
                    <div class="form-group"><label>Section:</label><input type="text" class="form-control" name="grade_section" required></div>
                    <div class="form-group"><label>Guardian:</label><input type="text" class="form-control" name="guardian_name"></div>
                    <div class="form-group"><label>Contact Number:</label><input type="text" class="form-control" name="contact_number"></div>
                    <div class="form-group"><label>LRN:</label><input type="text" class="form-control" name="lrn" required></div>
                    <div class="form-group">
                        <label>Photo:</label>
                        <input type="file" class="form-control-file" name="learner_photo" accept="image/*" onchange="previewAddPhoto(event)">
                        <img id="addPhotoPreview" src="" alt="Photo Preview" class="img-fluid mt-2" style="max-height:200px; display:none;">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-dark">Add Learner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Update Learner Modal -->
<div class="modal fade" id="updateLearnerModal" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Learner</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                <form action="./endpoint/update-learner.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="updatelearnerId" name="learner_id">
                    <input type="hidden" id="currentPhoto" name="current_photo">
                    <div class="form-group"><label>Last Name:</label><input type="text" id="updatelastName" name="last_name" class="form-control" required></div>
                    <div class="form-group"><label>First Name:</label><input type="text" id="updatefirstName" name="first_name" class="form-control" required></div>
                    <div class="form-group"><label>Middle Name:</label><input type="text" id="updatemiddleName" name="middle_name" class="form-control"></div>
                    <div class="form-group"><label>Grade:</label><input type="text" id="updatelearnerGrade" name="grade_level" class="form-control" required></div>
                    <div class="form-group"><label>Section:</label><input type="text" id="updatelearnerSection" name="grade_section" class="form-control" required></div>
                    <div class="form-group"><label>Guardian:</label><input type="text" id="updateguardianName" name="guardian_name" class="form-control"></div>
                    <div class="form-group"><label>Contact Number:</label><input type="text" id="updatecontactNumber" name="contact_number" class="form-control"></div>
                    <div class="form-group"><label>LRN:</label><input type="text" id="updateLRN" name="lrn" class="form-control" required></div>
                    <div class="form-group">
                        <label>Photo:</label>
                        <input type="file" id="updatePhoto" name="learner_photo" class="form-control-file" accept="image/*" onchange="previewUpdatePhoto(event)">
                        <img id="updatePhotoPreview" src="" alt="Photo Preview" class="img-fluid mt-2" style="max-height:200px; display:none;">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-dark">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Floating Scroll Buttons -->
<button id="scrollUpBtn" class="scroll-btn up">▲</button>
<button id="scrollDownBtn" class="scroll-btn down">▼</button>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#learnerTable').DataTable({ "columnDefs": [{ "orderable": false, "targets": 7 }] });
});

function updateLearner(learner_id, photoUrl) {
    $("#updateLearnerModal").modal("show");
    $("#updatelearnerId").val($("#learnerID-" + learner_id).text());
    $("#updatelastName").val($("#lastName-" + learner_id).text());
    $("#updatefirstName").val($("#firstName-" + learner_id).text());
    $("#updatemiddleName").val($("#middleName-" + learner_id).text());
    $("#updatelearnerGrade").val($("#learnerGrade-" + learner_id).text());
    $("#updatelearnerSection").val($("#learnerSection-" + learner_id).text());
    $("#updateguardianName").val($("#guardianName-" + learner_id).text());
    $("#updatecontactNumber").val($("#contactNumber-" + learner_id).text());
    $("#updateLRN").val($("#LRN-" + learner_id).text());

    if(photoUrl) {
        $("#updatePhotoPreview").attr("src", photoUrl).show();
        $("#currentPhoto").val(photoUrl);
    } else {
        $("#updatePhotoPreview").hide();
        $("#currentPhoto").val('');
    }
}

function previewAddPhoto(event) {
    const preview = document.getElementById('addPhotoPreview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}

function previewUpdatePhoto(event) {
    const preview = document.getElementById('updatePhotoPreview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}

function deleteLearner(learner_id) {
    if (confirm("Are you sure you want to delete this learner?")) {
        window.location = "./endpoint/delete-learner.php?learner=" + learner_id;
    }
}

// Show scroll buttons when any modal opens
$('#addLearnerModal, #updateLearnerModal').on('shown.bs.modal', function () {
    $("#scrollUpBtn, #scrollDownBtn").fadeIn(150);
}).on('hidden.bs.modal', function () {
    $("#scrollUpBtn, #scrollDownBtn").fadeOut(150);
});

// Scroll up button
$("#scrollUpBtn").click(function () {
    let body = $(".modal.show .modal-body");
    body.animate({ scrollTop: 0 }, 500);
});

// Scroll down button
$("#scrollDownBtn").click(function () {
    let body = $(".modal.show .modal-body");
    body.animate({ scrollTop: body[0].scrollHeight }, 500);
});

</script>
</body>
</html>
