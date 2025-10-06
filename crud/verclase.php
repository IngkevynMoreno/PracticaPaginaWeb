<?php
include "../src/model.php"; 

$model = new model();
$planes = $model->ObtenerDatos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Planes de Clase</title>
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #999;
            padding: 10px;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h1, h3 {
            text-align: center;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h1>Lista de planes de clase</h1>

<?php if (!empty($planes)): ?>
    <table>
        <tr>
            <th>Título</th>
            <th>Materia</th>
            <th>Grado</th>
            <th>Objetivos</th>
            <th>Actividades</th>
            <th>Recursos</th>
        </tr>
        <?php foreach ($planes as $plan): ?>
        <tr>
            <td><?= htmlspecialchars($plan->titulo) ?></td>
            <td><?= htmlspecialchars($plan->materia) ?></td>
            <td><?= htmlspecialchars($plan->grado) ?></td>
            <td><?= htmlspecialchars($plan->objetivos) ?></td>
            <td><?= htmlspecialchars($plan->actividades) ?></td>
            <td><?= htmlspecialchars($plan->recursos) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <h3>No hay planes registrados.</h3>
<?php endif; ?>

<a href="index.php">Volver al inicio</a>

</body>
</html>
