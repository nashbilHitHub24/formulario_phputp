<?php
    // actualizar.php
    require_once ("conexion.php");
    $lenguajes = implode(", ", $_POST['lenguajes']);
    
    mysqli_query($conexion, "UPDATE informacion SET nombre='$_POST[nombre]', apellido='$_POST[apellido]', email='$_POST[email]', lenguajes='$lenguajes', facultad='$_POST[facultad]', sexo='$_POST[sexo]', comentarios='$_POST[comentarios]' WHERE id='$_POST[id]'")
    or die ("Problemas en la actualizacion".mysqli_error($conexion));   
    mysqli_close($conexion);
    echo "Se ha actualizado correctamente los datos.";
?>