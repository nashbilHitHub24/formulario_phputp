<?php
    // eliminar.php
    require_once ("conexion.php");
    mysqli_query($conexion, "DELETE FROM informacion WHERE id='$_POST[id]'")
    or die ("Problemas en la eliminacion".mysqli_error($conexion));   
    mysqli_close($conexion);
    echo "Se ha eliminado correctamente los datos.";
?>
