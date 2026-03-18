<?php
/* PHP Indexed Arrays
In indexed arrays each item has an index number.

The first array item has index 0, the second array item has index 1, etc.


$student = array("rakash", "arjun", "preeti");

// var_dump($student);
echo "students in index 0 is: {$student[0]}";
*/

/* Associative arrays use named keys, instead of numeric indices.
$car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
// var_dump($car);
// echo $car["model"];

$car["year"]= 2026; 

foreach($car as $x => $y) {
    echo "$x: $y <br>";
}

*/




?>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "a_to_z";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //   echo "connected successfully";
} catch (PDOException $e) {
    die("Could not connect. " . $e->getMessage());
}

$sql = "SELECT * FROM student";
$result = $conn->query($sql);
// Process the result set
if ($result) {
    while ($row = $result->fetch()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td> <br>";
        echo "<td>" . $row['name']  . "</td> <br>";
        echo "<td>" . $row['email'] . "</td> <br>";
        echo "</tr>";
    }
}


?>

