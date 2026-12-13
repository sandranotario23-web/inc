<?php
$titulo = "Gestionar Carta";


include("header.php");
include("nav.php");
?>
<div class="contenido">
    <input type="submit" value="Editar" />
    <table>
        <td>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Imagen</th>
            <th>Alérgenos</th>
            <th>Cantidad</th>
        </td>
        <td>
            <!-- Aqui van los datos EDITABLES (con un formulario) -->
            <!--Estos datos se ponen con un array (en otro fichero) -->
        </td>
    </table>

</div>


<?php
include("footer.php");
?>