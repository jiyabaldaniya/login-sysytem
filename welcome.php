<?php
session_start();

if (!isset($_SESSION['uname'])) {
    header("location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Welcome Page</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">My Website</span>
            <div class="ms-auto">
                <a href="logout.php" class="btn btn-light btn-sm">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Welcome Section -->
    <div class="container mt-5">
        <div class="card shadow-lg p-5 text-center">
            <h2 class="mb-3">Welcome, <?php echo $_SESSION['uname']; ?> </h2>
            <p class="text-muted">You have successfully logged into your account.</p>

            <div class="mt-4">
                <a href="logout.php" class="btn btn-danger">
                    <i class="fa fa-power-off"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>