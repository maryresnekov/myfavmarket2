<?php

include("db.php");

$sql = "SELECT * FROM users";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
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
        .btn-accent { background-color: var(--accent); border-color: var(--accent); color: white; }
        .hero { background: linear-gradient(135deg, var(--primary), #2a4a75); color: white; padding: 90px 0; }
        .card { transition: all 0.3s ease; border: none; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(0,0,0,0.12) !important; }
    </style>
</head>
<body>

<h1>Manage Users</h1>

<table border="1">

<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Role</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo $row['first_name']; ?></td>

<td><?php echo $row['last_name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['role']; ?></td>

</tr>

<?php
}
?>

</table>

</body>
</html>