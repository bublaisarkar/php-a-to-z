<?php 
if(isset($_GET['submit'])){
    echo readfile("story.txt");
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

<form action="index.php" method="get">
    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Incidunt corporis similique est, perferendis nam, praesentium sapiente ex amet provident temporibus facere doloremque aperiam eaque qui vel dicta voluptates deleniti. Nemo molestiae, unde rerum placeat vitae porro nam totam sed atque provident sapiente dignissimos perspiciatis illum voluptates ipsam deserunt aliquam fugit nisi eum dolore, est maiores iusto? Est laborum eligendi ipsam deleniti expedita possimus! Quod magnam, maxime adipisci eligendi dolor, quia praesentium deleniti dolore sapiente temporibus nobis iure facilis possimus incidunt est dignissimos ratione nulla eveniet repellat, modi quaerat nam pariatur atque eos. Voluptatum, quibusdam dolor. Est facilis rerum enim magnam!</p>
    <input type="submit" name="submit" value="readmore..">
</form>
    
</body>
</html>