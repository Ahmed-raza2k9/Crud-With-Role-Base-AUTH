<?php
include './config.php';
session_start();
if (isset($_SESSION['role']) || isset($_SESSION['username'])) {
    header('Location: read.php');
    exit();
}
if (isset($_POST['btnlogin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];


    $userData = "SELECT * FROM users WHERE user_email = '$email' ";
    $dataResult = mysqli_query($connection, $userData);
    $fetchData = mysqli_fetch_assoc($dataResult);

    if (mysqli_num_rows($dataResult) < 1) {
        echo "<script>alert('Account Not Found! Please Register');</script>";

    } else {
        if (password_verify($password, $fetchData['user_password'])) {

            if ($fetchData['role_id'] == 1) {
                $_SESSION['role'] = 'admin';
                $_SESSION['username'] = $fetchData['user_name'];
                header('Location: ./read.php');
            } else {
                $_SESSION['role'] = 'user';
                $_SESSION['username'] = $fetchData['user_name'];
                header('Location: ./read.php');
            }

        } else {
            echo "<script>alert('Password not Match');</script>";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./styles.css">
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4 rounded-4" style="max-width: 400px; width: 100%;">
            <h3 class="text-center mb-4">Login</h3>
            <form method="POST">
                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Enter password" required>
                </div>
                <!-- Submit Button -->
                <div class="d-grid">
                    <button name="btnlogin" type="submit" class="btn btn-primary rounded-3">Login</button>
                </div>
                <p class="text-center mt-3">Don't have an account! <a class="text-decoration-none"
                        href="./register.php">Register</a>.</p>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>