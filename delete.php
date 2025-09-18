<?php
include './config.php';
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
    header('Location: read.php');
    exit();
}

$selectedId = $_GET['id'];

$deleteQuery = "DELETE FROM students WHERE student_id = $selectedId";
$deleteResult = mysqli_query($connection, $deleteQuery);
if ($deleteQuery) {
    header('Location: ./read.php');
} else {
    echo "<script>alert('Somethinf went wrong;');</script>";

}

?>