<?php
$producto="libro";
$precio=10;
$cantidad=2;
$total=$cantidad * $precio;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
<p> producto: <?php echo $producto  ?>   </p>
<p> precio:   <?php echo $precio    ?>   </p>
<p> cantidad: <?php echo $cantidad  ?>   </p>
<p> total:    <?php echo $total     ?>   </p>
</body>
</html>