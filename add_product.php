<?php
include("db.php");
$message = "";

if(isset($_POST['add_product'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $condition = $_POST['condition'];

    $sql = "INSERT INTO products (user_id, title, description, price, item_condition, status) 
            VALUES (1, '$title', '$description', '$price', '$condition', 'Available')";
    
    mysqli_query($conn, $sql);
    $message = "Product Added Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - My Fav Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        :root { --primary: #1E3A5F; --accent: #2EC4B6; }
        body { background-color: #F8F9FA; color: #212529; }
        .navbar { background-color: var(--primary) !important; }
        .btn-accent { background-color: var(--accent); border-color: var(--accent); color: white; }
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Add New Product</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Price (R)</label>
                                    <input type="number" step="0.01" name="price" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Condition</label>
                                    <input type="text" name="condition" class="form-control" placeholder="e.g. New, Good, Used" required>
                                </div>
                            </div>
                            <button type="submit" name="add_product" class="btn btn-accent w-100 py-3">Post Product for Sale</button>
                        </form>
                        
                        <?php if($message): ?>
                            <div class="alert alert-success mt-3 text-center"><?php echo $message; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>