<?php
include 'db.php';

try {

    $sql = "UPDATE student SET id='4' WHERE name='Arun dey'";

    $conn->exec($sql);

    // echo "Record updated successfully";
    if($conn){
        header("Location: fetchdata.php");
    };

} catch(PDOException $e) {

    echo "Error updating record: " . $e->getMessage();

}

$conn = null;
?>