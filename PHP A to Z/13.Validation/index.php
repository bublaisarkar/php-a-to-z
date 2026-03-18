<?php
if (isset($_POST['submit'])) {
    $val1 = $_POST['name'];
    $val2 = $_POST['email'];

    if (empty($name)) {
        $name_error = "Please enter your name";
    }
    if (empty($email)) {
        $email_error = "Please enter your email";
    }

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
        <input type="text" name="name" value="<?php if (isset($name_error)) {
                                                    echo "{$name_error}";
                                                } ?>" placeholder="Enter your name"><br><br>
        <input type="email" name="email" value="<?php if (isset($email_error)) {
                                                    echo "{$email_error}";
                                                } ?>" placeholder=" Enter your email"><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>

</html>