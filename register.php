<?php
include './config.php';
session_start();
if (isset($_SESSION['role']) || isset($_SESSION['username'])) {
    header('Location: read.php');
    exit();
}
if (isset($_POST['btnregister'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $checkUserExist = "SELECT * FROM users WHERE user_email = '$email' ";
    $checkUserResult = mysqli_query($connection, $checkUserExist);

    if (mysqli_num_rows($checkUserResult) > 0) {
        echo "<script>alert('User Already Exist');</script>";
    } else if ($password != $confirm_password) {

        echo "<script>alert('Password Not Match');</script>";

    } else {
        $encryptedPassword = password_hash($password, PASSWORD_DEFAULT);
        $insertQuery = "INSERT INTO `users`(`user_name`, `user_email`, `user_password`, `role_id`) VALUES ('$username','$email','$encryptedPassword',2)";
        $insertResult = mysqli_query($connection, $insertQuery);
        if ($insertQuery) {
            header('Location: ./login.php');
        } else {

            echo "<script>alert('Data not inserted! Something went wrong.');</script>";
        }
    }

}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./styles.css">
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4 rounded-4" style="max-width: 400px; width: 100%;">
            <h3 class="text-center mb-4">Register</h3>
            <form method="POST">

                <!-- Username -->
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter username"
                        required>
                </div>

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

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                        placeholder="Re-enter password" required>
                </div>

                <!-- Submit Button -->
                <div class="d-grid">
                    <button name="btnregister" type="submit" class="btn btn-primary rounded-3">Register</button>
                </div>
                <p class="text-center mt-3">ALready have an account! <a class="text-decoration-none"
                        href="./login.php">Login</a>.</p>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>