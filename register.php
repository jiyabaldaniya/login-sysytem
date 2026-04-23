<?php
include 'config.php';
session_start();

if (isset($_SESSION['uname'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['submit'])) {

    $uname = trim($_POST['uname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM user WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 0) {

        $sql = "INSERT INTO user (uname,email,password) 
                VALUES ('$uname','$email','$password')";
        mysqli_query($conn, $sql);

        echo "<script>alert('Registration Successful'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Email Already Exists');</script>";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Register Page</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="width: 400px;">

            <h3 class="text-center mb-4">Register</h3>

            <form action="" method="post">

                <!-- Username -->
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa fa-user"></i>
                        </span>
                        <input type="text" class="form-control"
                            placeholder="User Name" name="uname" required>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control"
                            placeholder="Email" name="email" required>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa fa-lock"></i>
                        </span>
                        <input type="password" class="form-control"
                            placeholder="Password" name="password"
                            id="password" required>

                        <span class="input-group-text"
                            style="cursor:pointer;"
                            onclick="togglePassword()">
                            <i class="fa fa-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="d-grid">
                    <input type="submit" class="btn btn-primary"
                        name="submit" value="Register">
                </div>

                <div class="text-center mt-3">
                    <small>
                        Have an Account?
                        <a href="index.php">Login Here</a>
                    </small>
                </div>

            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Show / Hide Password Script -->
    <script>
        function togglePassword() {
            var password = document.getElementById("password");
            var eyeIcon = document.getElementById("eyeIcon");

            if (password.type === "password") {
                password.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                password.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }
    </script>

</body>

</html>