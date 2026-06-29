<?php

include("db.php");

$message = "";

if(isset($_POST['send_message']))
{
    $message_text = $_POST['message'];

    $sql = "INSERT INTO messages
    (sender_id, receiver_id, product_id, message)
    VALUES
    (1, 1, 1, '$message_text')";

    mysqli_query($conn, $sql);

    $message = "Message Sent Successfully!";
}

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

<h1>Contact Seller</h1>

<form method="POST">

<textarea
name="message"
placeholder="Type your message here"
required></textarea>

<br><br>

<button
type="submit"
name="send_message">

Send Message

</button>

</form>

<p><?php echo $message; ?></p>

</body>
</html>