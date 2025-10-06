
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar plan de clase</title>
</head>
<body>
<h1><center>Actualizar plan de clase</center></h1>
<form method="POST" action="../src/controller.php">
    
    <input type="hidden" name="action" value="actualizar">

    <input type="text" name="titulo" placeholder="Título">
    <input type="text" name="materia" placeholder="Materia">
    <input type="text" name="grado" placeholder="Grado">
    <input type="text" name="objetivos" placeholder="Objetivos">
    <input type="text" name="actividades" placeholder="Actividades">
    <input type="text" name="recursos" placeholder="Recursos">
   <button type="submit">Guardar</button> </form>
</body>
</html>