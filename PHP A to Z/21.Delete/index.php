<?php
include 'db.php';

try {

    $sql = "DELETE FROM student WHERE id=4";

    $conn->exec($sql);

    // echo "Record deleted successfully";
    if($conn){
        header("Location: fetchdata.php");
    };

} catch(PDOException $e) {

    echo "Error deleting record: " . $e->getMessage();

}

$conn = null;
?>