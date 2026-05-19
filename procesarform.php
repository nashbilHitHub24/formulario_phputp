<?php

require_once("conexion.php");

$lenguajes = implode(", ", $_POST['lenguajes']);

mysqli_query($conexion,
"INSERT INTO informacion
(nombre, apellido, email, lenguajes, facultad, sexo, comentarios)

VALUES
(
'$_POST[nombre]',
'$_POST[apellido]',
'$_POST[email]',
'$lenguajes',
'$_POST[facultad]',
'$_POST[sexo]',
'$_POST[comentarios]'
)")
or die("Problemas en la inserción: "
. mysqli_error($conexion));

mysqli_close($conexion);

echo "Se ha registrado correctamente los datos.";

?>