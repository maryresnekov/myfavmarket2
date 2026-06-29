<?php include("db.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Fav Market</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        :root {
            --primary: #1E3A5F;
            --accent: #2EC4B6;
        }
        body { 
            background-color: #F8F9FA; 
            color: #212529;
        }
        .navbar { background-color: var(--primary) !important; }
        .btn-accent { 
            background-color: var(--accent); 
            border-color: var(--accent); 
            color: white; 
        }
        .hero { 
            background: linear-gradient(135deg, var(--primary), #2a4a75); 
            color: white; 
            padding: 90px 0;
        }
        .card { 
            transition: all 0.3s ease; 
            border: none;
        }
        .card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.12) !important; 
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="index.php">My Fav Market</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="products.php">Browse Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_product.php">Sell Item</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_products.php">My Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact_seller.php">Messages</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Welcome to My Fav Market</h1>
            <p class="lead">Buy and sell products in your local community</p>
            <a href="products.php" class="btn btn-light btn-lg mt-3 px-4">Browse Products</a>
            <a href="add_product.php" class="btn btn-accent btn-lg mt-3 ms-3 px-4">Post an Item</a>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row g-4">
            <!-- User Pages -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary">User Pages</h5>
                        <a href="register.php" class="btn btn-outline-primary d-block mb-2">Register Account</a>
                        <a href="login.php" class="btn btn-outline-primary d-block mb-2">Login</a>
                        <a href="products.php" class="btn btn-outline-primary d-block mb-2">Browse Products</a>
                        <a href="add_product.php" class="btn btn-accent d-block mb-2">Add Product</a>
                        <a href="my_products.php" class="btn btn-outline-primary d-block mb-2">My Products</a>
                        <a href="contact_seller.php" class="btn btn-outline-primary d-block">Contact Seller</a>
                    </div>
                </div>
            </div>

            <!-- Admin Pages -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Admin Pages</h5>
                        <a href="admin_dashboard.php" class="btn btn-outline-danger d-block mb-2">Admin Dashboard</a>
                        <a href="manage_users.php" class="btn btn-outline-danger d-block mb-2">Manage Users</a>
                        <a href="manage_products.php" class="btn btn-outline-danger d-block">Manage Products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>