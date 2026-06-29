<?php
include("db.php");

$user_query = mysqli_query($conn, "SELECT * FROM users");
$product_query = mysqli_query($conn, "SELECT * FROM products");

$total_users = mysqli_num_rows($user_query);
$total_products = mysqli_num_rows($product_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - My Fav Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        :root { --primary: #1E3A5F; --accent: #2EC4B6; }
        body { background-color: #F8F9FA; color: #212529; }
        .navbar { background-color: var(--primary) !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">My Fav Market</a>
            <span class="navbar-text">Admin Dashboard</span>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4 text-primary">Admin Dashboard</h2>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm text-center p-4">
                    <h3 class="text-accent"><?php echo $total_users; ?></h3>
                    <p class="mb-0">Total Users</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm text-center p-4">
                    <h3 class="text-accent"><?php echo $total_products; ?></h3>
                    <p class="mb-0">Total Products</p>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <a href="manage_users.php" class="btn btn-outline-primary btn-lg me-3">Manage Users</a>
            <a href="manage_products.php" class="btn btn-outline-primary btn-lg">Manage Products</a>
        </div>
    </div>

</body>
</html>