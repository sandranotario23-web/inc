<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ejercicio 3.6</title>
</head>
<body>
    <form action="actividad3.6.php" method="get">
        <label for="nombre">Nombre: </label>
        <input type="text" name="nombre" id="nombre" />
        <br /><br />
        <label for="apellido">Apellido: </label>
        <input type="text" name="apellido" id="apellido" />
        <br /><br />
        <label for="telefono">Telefono: </label>
        <input type="tel" name="telefono" id="telefono" />
        <br /><br />
        <label for="direccion">Dirección: </label>
        <input type="text" name="direccion" id="direccion" />
        <br /><br />
        <label for="poblacion">Población: </label>
        <input type="text" name="poblacion" id="poblacion" />
        <br /><br />
        <label for="provincia">Provincia: </label>
        <input type="text" name="provincia" id="provincia" />
        <br /><br />
        <label for="fechaNacimiento">Fecha nacimiento: </label>
        <input type="text" name="fechaNacimiento" id="fechaNacimiento" />
        <br /><br />
        <label for="estudios">Estudios: </label>
        <select name="estudios" id="estudios">
            <option value="eso">ESO</option>
            <option value="bachillerato">Bachillerato</option>
            <option value="cicloFormativo">Ciclo Formativo</option>
        </select><br /><br />
        <button type="submit">Enviar</button>
    </form>
    <table>
        <tr>
            <td>"<p>{$clave} => {$valor}</p>"</td>
        </tr>
        <tr>
            <td>"<p>{$clave} => {$valor}</p>"</td>
        </tr>
        <tr>
            <td>"<p>{$clave} => {$valor}</p>"</td>
        </tr>
        <tr>
            <td>"<p>{$clave} => {$valor}</p>"</td>
        </tr>
        <tr>
            <td>"<p>{$clave} => {$valor}</p>"</td>
        </tr>
        <tr>
            <td>"<p>{$clave} => {$valor}</p>"</td>
        </tr>
        <tr>
            <td>"<p>{$clave} => {$valor}</p>"</td>
        </tr>
        <tr>
            <td>"<p>{$clave} => {$valor}</p>"</td>
        </tr>
    </table>
</body>
</html>