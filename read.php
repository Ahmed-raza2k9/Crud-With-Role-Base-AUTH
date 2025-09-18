<?php
include './config.php';
session_start();

if (!isset($_SESSION['role']) || !isset($_SESSION['username'])) {
    header('Location: ./login.php');
    exit();
}
$fetchAllStudents = "SELECT * FROM students";
$fetchResult = mysqli_query($connection, $fetchAllStudents);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students List</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="./styles.css">

</head>

<body class="bg-light p-5">
    <div class="d-flex justify-content-between align-items-center mb-3 gap-4">
        <!-- Left buttons -->
        <div class="read-buttons">
            <a href="./create.php" class="btn btn-success btn-sm">ADD STUDENT</a>
            <a href="./logout.php" class="btn btn-danger btn-sm">LOG OUT</a>
        </div>
        <div class="role">
            <p class="text-uppercase text-secondary"><?php echo $_SESSION['role'] ?></p>
        </div>
        <!-- Right text -->
        <h3 class="mb-0 text-uppercase"><i class="fa-solid fa-user"></i>
            <span class="text-success"><?php echo $_SESSION['username']; ?></span>
        </h3>
    </div>

    <div class="container">
        <h3 class="mb-4 text-center">Registered Students</h3>

        <div class="table-responsive shadow-sm rounded-4">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Enrollment ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Batch</th>
                        <?php if ($_SESSION['role'] == 'admin') { ?>
                            <th>Actions</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php foreach ($fetchResult as $student) { ?>
                        <tr>
                            <td><?php echo $student['student_enrollment_id'] ?></td>
                            <td><?php echo $student['student_name'] ?></td>
                            <td><?php echo $student['student_email'] ?>
                                <?php if ($_SESSION['role'] == 'admin') { ?>
                                    <a class="btn btn-sm btn-warning" href="mailto:<?php echo $student['student_email'] ?>"><i
                                            class="fa-solid fa-envelope"></i></a>
                                <?php } ?>
                            </td>
                            <td><?php echo $student['student_batch'] ?></td>
                            <?php if ($_SESSION['role'] == 'admin') { ?>
                                <td>
                                    <a href="edit.php?id=<?php echo $student['student_id'] ?>" class="btn btn-sm btn-warning"><i
                                            class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $student['student_id'] ?>"
                                        class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>