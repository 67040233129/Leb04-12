<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>

<body>

<?php
$name  = htmlspecialchars($_GET['name']  ?? 'No name provided', ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_GET['email'] ?? 'No email provided', ENT_QUOTES, 'UTF-8');
?>

<div class="welcome-box">
    <h2>Welcome!</h2>

    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>

    <a href="form_handling_get.php">Back</a>
</div>

</body>
</html>
