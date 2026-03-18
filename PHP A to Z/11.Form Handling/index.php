<?php
if(isset($_POST['submit'])){
$val1 = $_POST['name'];
$val2 = $_POST['password'];

// echo "Name is: {$val1} <br>";
// echo "Password is: {$val2}";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        .formclass{
            width: 300px;
        }

        .formclass input {
            display: flex;
            flex-direction: column;
            margin-left: 50px;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .button{
            background-color: green;
            border: none;
        }
    </style>
</head>
<body>
    <form class="formclass" action="index.php" method="post">
        <input type="text" name="name" placeholder="Enter your name">
        <input type="password" name="password" placeholder="Enter your password">
        <input class="button" type="submit" name="submit" value="Submit">
    </form>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo isset($val1) ? $val1 : ""; ?></td>
                <td><?php echo isset($val2) ? $val1 : ""; ?></td>
            </tr>
        </tbody>
    </table>
    
</body>
</html>