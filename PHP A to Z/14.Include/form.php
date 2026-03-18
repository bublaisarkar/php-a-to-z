<?php
if (isset($_POST['submit'])) {
    $val1 = $_POST['name'];
    $val2 = $_POST['pass'];

    echo "{$val1} <br> {$val2}";
}
?>

<form class="" action="index.php" method="post">
    <input type="text" name="name" value="" required>
    <input type="password" name="pass" value="" required>
    <input type="submit" name="submit" value="Submit">
</form>