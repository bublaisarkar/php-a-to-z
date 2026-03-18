<?php
if (isset($_POST['submit'])) {

    $filename = $_FILES['filename']['name'];

    $temp_location = $_FILES['filename']['tmp_name'];

    $our_location = "upload/ . $filename";

    move_uploaded_file($temp_location, $our_location);
    echo "File uploaded successfully";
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
    <form action="index.php" method="post" enctype="multipart/form-data">
        <label for="">Select image to upload:</label>
        <input type="file" name="filename">
        <input type="submit" name="submit" value="Upload Image">
    </form>
</body>

</html>