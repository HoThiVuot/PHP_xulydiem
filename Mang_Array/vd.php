<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Mảng trong PHP </title>
    <style>

    </style>
</head>
<body>
 <?php
$colors = array("Red", "Green", "Blue");
foreach ($colors as $key => $value) {
    echo "<span style='color: $value;'>$value</span><br>";
}
?>
</body>
</html>