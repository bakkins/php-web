<?php 
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $feedback = htmlspecialchars($_POST['feedback']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form success</title>
</head>
<body>
    <h1>Form submitted succesfully</h1>
    <p>Name:<?php echo $name?></p>
    <p>Email:<?php echo $email?></p>
    <p>Feedback:<?php echo $feedback?></p>
</body>
</html>