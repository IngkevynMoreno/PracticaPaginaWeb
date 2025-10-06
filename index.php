

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App de practica</title>
</head>
<body>
    <h1><center>Bienvenido docente</center></h1>

    <h2>¿Qué desea hacer?</h2>  

    <form method="POST" action="/crud/crearclase.php">
        <button type="submit" name="action" value="create">Crear nuevo plan de clase</button>
    </form>

    <form method="POST" action="/crud/verclase.php">
        <button type="submit" name="action" value="read">Ver clases existentes</button>
    </form>

     <form method="POST" action="/crud/actualizarclase.php">
        <button type="submit" name="action" value="update">Actualizar plan de clase</button>
     </form>  

    <form method="POST" action="crud/eliminarclase.php">
        <button type="submit" name="action" value="delete">Eliminar plan de clase</button>
    </form>
    

    
    </body>
</html>






