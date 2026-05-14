<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <?php
    require_once ("conexion.php");
    mysqli_query($conexion, "INSERT INTO informacion (nombre, apellido, email, lenguajes, facultad, sexo, comentarios) VALUES ('$_POST[nombre]', '$_POST[apellido]', '$_POST[email]', '$_POST[lenguajes]', '$_POST[facultad]', '$_POST[sexo]', '$_POST[comentarios]')")
    or die ("Problemas en la insercion".mysqli_error($conexion));   
    mysqli_close($conexion);
    echo "Se ha registrado correctamente los datos.";
    ?>
</body>
</html>