<?php
include './config.php';
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
    header('Location: read.php');
    exit();
}

$selectedId = $_GET['id'];
$fetchData = "SELECT * FROM students WHERE student_id = $selectedId";
$fetchDataResult = mysqli_query($connection, $fetchData);
$studentData = mysqli_fetch_assoc($fetchDataResult);

if (isset($_POST['btnUpdate'])) {
    $studentEnrollmentID = $_POST['student_enroll_id'];
    $studentName = $_POST['student_name'];
    $studentEmail = $_POST['student_email'];
    $studentBatch = $_POST['student_batch'];
    $updateQuery = "UPDATE `students` SET `student_enrollment_id`='$studentEnrollmentID',`student_name`='$studentName',`student_email`='$studentEmail',`student_batch`='$studentBatch' WHERE student_id = $selectedId";
    $updateResult = mysqli_query($connection, $updateQuery);
    if ($updateResult) {
        header('Location: ./read.php');
    } else {
        echo "<script>alert('Student Not Inserted! Something WEnt Wrong')</script>";
    }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Update</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./styles.css">
</head>

<body class="bg-light">
    <a href="./read.php" class="btn btn-success m-4">GO BACK</a>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4 rounded-4" style="max-width: 500px; width: 100%;">
            <h3 class="text-center mb-4">Update Student</h3>
            <form method="POST">

                <!-- Enroll ID -->
                <div class="mb-3">
                    <label for="enroll_id" class="form-label">Enrollment ID</label>
                    <input type="text" class="form-control" id="enroll_id" name="student_enroll_id"
                        placeholder="Enter enrollment ID" required
                        value="<?php echo $studentData['student_enrollment_id'] ?>">
                </div>

                <!-- Student Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" name="student_name" placeholder="Enter full name"
                        required value="<?php echo $studentData['student_name'] ?>">
                </div>

                <!-- Student Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="student_email" placeholder="Enter email"
                        required value="<?php echo $studentData['student_email'] ?>">
                </div>

                <!-- Student Batch -->
                <div class="mb-3">
                    <label for="batch" class="form-label">Batch</label>
                    <input type="text" class="form-control" id="batch" name="student_batch"
                        placeholder="Enter batch (e.g. 2023-A)" required
                        value="<?php echo $studentData['student_batch'] ?>">
                </div>

                <!-- Submit Button -->
                <div class="d-grid">
                    <button type="submit" name="btnUpdate" class="btn btn-success rounded-3">Update Student</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>