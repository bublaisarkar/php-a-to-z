<?php
if (isset($_GET['submit'])) {
    $val1 = $_GET['name'];
    $val2 = $_GET['pass'];
    
    if (empty($val1)) {
        echo "Name is empty";
    } else {
        echo "Your entered name is: {$val1} <br><br>";
    }

    if (empty($val2)) {
        echo "password is empty";
    } else {
        echo "Your entered name is: {$val2} <br><br>";
    }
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
    <form class="" action="index.php" method="get">
        <input type="text" name="name" value=""><br><br>
        <input type="password" name="pass" value=""><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>


</body>

</html>