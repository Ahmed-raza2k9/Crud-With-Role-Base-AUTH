<?php
include './config.php';
session_start();
if (!isset($_SESSION['role']) || !isset($_SESSION['username'])) {
    header('Location: ./login.php');
    exit();
}

if (isset($_POST['btnregister'])) {
    $studentEnrollmentID = $_POST['student_enroll_id'];
    $studentName = $_POST['student_name'];
    $studentEmail = $_POST['student_email'];
    $studentBatch = $_POST['student_batch'];

    $checkStudnetQuery = "SELECT * FROM students WHERE student_enrollment_id = $studentEnrollmentID ";
    $checkStudentResult = mysqli_query($connection, $checkStudnetQuery);
    if (mysqli_num_rows($checkStudentResult) > 0) {
        echo "<script>alert('Student Already Exist')</script>";
    } else {
        $insertQuery = "INSERT INTO `students`(`student_enrollment_id`, `student_name`, `student_email`, `student_batch`) VALUES ('$studentEnrollmentID','$studentName','$studentEmail','$studentBatch')";
        $insertResult = mysqli_query($connection, $insertQuery);
        if ($insertResult) {
            header('Location: ./read.php');
        } else {
            echo "<script>alert('Student Not Inserted! Something WEnt Wrong')</script>";
        }
    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Register</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./styles.css">
</head>

<body class="bg-light">
    <a href="./read.php" class="btn btn-success m-3">SEE RECORDS</a>

    <div class="container d-flex justify-content-center align-items-center vh-100"> 
        <div class="card shadow-lg p-4 rounded-4" style="max-width: 500px; width: 100%;">
            <h3 class="text-center mb-4">Student Registration</h3>
            <form method="POST">
                
                <!-- Enroll ID -->
                <div class="mb-3">
                    <label for="enroll_id" class="form-label">Enrollment ID</label>
                    <input type="text" class="form-control" id="enroll_id" name="student_enroll_id"
                        placeholder="Enter enrollment ID" required>
                </div>

                <!-- Student Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" name="student_name" placeholder="Enter full name"
                        required>
                </div>

                <!-- Student Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="student_email" placeholder="Enter email"
                        required>
                </div>

                <!-- Student Batch -->
                <div class="mb-3">
                    <label for="batch" class="form-label">Batch</label>
                    <input type="text" class="form-control" id="batch" name="student_batch"
                        placeholder="Enter batch (e.g. 2023-A)" required>
                </div>

                <!-- Submit Button -->
                <div class="d-grid">
                    <button type="submit" name="btnregister" class="btn btn-success rounded-3">Register Student</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>