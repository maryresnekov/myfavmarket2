<?php
include("db.php");

$sql = "SELECT * FROM products WHERE user_id = 1";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products - My Fav Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        :root { --primary: #1E3A5F; --accent: #2EC4B6; }
        body { background-color: #F8F9FA; color: #212529; }
        .navbar { background-color: var(--primary) !important; }
        .btn-accent { background-color: var(--accent); border-color: var(--accent); color: white; }
        .card { transition: all 0.3s ease; border: none; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(0,0,0,0.12) !important; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">My Fav Market</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4 text-primary">My Products</h2>
        
        <div class="row g-4">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($row['description'], 0, 120)); ?>...</p>
                                <p class="fw-bold fs-5 text-accent">R<?php echo number_format($row['price'], 2); ?></p>
                                <p><small>Condition: <?php echo htmlspecialchars($row['item_condition']); ?></small></p>
                                <a href="product_details.php" class="btn btn-accent w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-muted">You haven't posted any products yet.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>