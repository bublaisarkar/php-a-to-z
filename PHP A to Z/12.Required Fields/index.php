<?php
if(isset($_POST['submit'])){
    $val1 = $_POST['name'];
    $val2 = $_POST['pass'];

    echo "{$val1} <br> {$val2}";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <form class="" action="index.php" method="post">
        <input type="text" name="name" value="" required>
        <input type="password" name="pass" value="" required>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>
</html>