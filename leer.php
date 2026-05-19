<?php
    require_once("conexion.php");
    $resultado = mysqli_query($conexion, "SELECT * FROM informacion where id='$_POST[id]'")
    or die ("Problemas en la consulta".mysqli_error($conexion));
    while ($reg = mysqli_fetch_array($resultado)) {
        echo "<table border='1' cellpadding='10'>";

        echo "<tr>
                <th>ID</th>
                <td>".$reg['id']."</td>
            </tr>";

        echo "<tr>
                <th>Nombre</th>
                <td>".$reg['nombre']."</td>
            </tr>";

        echo "<tr>
                <th>Apellido</th>
                <td>".$reg['apellido']."</td>
            </tr>";

        echo "<tr>
                <th>Email</th>
                <td>".$reg['email']."</td>
            </tr>";

        echo "<tr>
                <th>Lenguajes</th>
                <td>".$reg['lenguajes']."</td>
            </tr>";

        echo "<tr>
                <th>Facultad</th>
                <td>".$reg['facultad']."</td>
            </tr>";

        echo "<tr>
                <th>Sexo</th>
                <td>".$reg['sexo']."</td>
            </tr>";

        echo "<tr>
                <th>Comentarios</th>
                <td>".$reg['comentarios']."</td>
            </tr>";

        echo "</table><br><br>";
    }

    mysqli_close($conexion);
?>