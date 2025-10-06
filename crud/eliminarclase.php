<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar plan de clase</title>
</head>
<body>
<h1><center>Eliminar plan de clase</center></h1>
<form method="POST" action="/src/controller.php">

    <input type="hidden" name="action" value="eliminar">

    <input type="text" name="materia" placeholder="Materia">
    <input type="text" name="grado" placeholder="Grado">
   <button type="submit">Eliminar</button> </form>
</body>
</html>