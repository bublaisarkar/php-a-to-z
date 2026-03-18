<?php
if (isset($_POST['submit'])) {
    $val1 = $_POST['name'];
    
    if (empty($val1)) {
        echo "Name is empty";
    } else {
        echo "Your entered name is: {$val1} <br><br>";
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
    <form class="" action="index.php" method="post">
        <input type="text" name="name" value="">
        <input type="submit" name="submit" value="Submit">
    </form>


</body>

</html>