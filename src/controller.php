<?php


include "./model.php";


if (($_SERVER['REQUEST_METHOD']  == 'POST')) {


    $action = ($_POST['action'] ?? "");


    if ($action === "insertar") {

        $datos = [
            "titulo" => $_POST["titulo"],
            "materia" => $_POST["materia"],
            "grado" => $_POST["grado"],
            "objetivos" => $_POST["objetivos"],
            "actividades" => $_POST["actividades"],
            "recursos" => $_POST["recursos"]
        ];


        $model = new model();
        $resultado = $model->InsertarDatos($datos);

        if ($resultado) {
            echo ("El plan de clase se agrego correctamente");
            header("refresh:5;url=index.php");
            exit;
        } else {
            echo ("Error al agregar la clase");
            header("refresh:5;url=index.php");
            exit;
        }
    }
}

if (($_SERVER['REQUEST_METHOD']  == 'POST')) {


    $action = ($_POST['action'] ?? "");


    if ($action === "actualizar") {

        $datos = [
            "titulo" => $_POST["titulo"],
            "materia" => $_POST["materia"],
            "grado" => $_POST["grado"],
            "objetivos" => $_POST["objetivos"],
            "actividades" => $_POST["actividades"],
            "recursos" => $_POST["recursos"]
        ];


        $model = new model();
        $resultado = $model->ActualizarDatos($datos);
        if ($resultado) {
            echo ("El plan de clase se actualizo correctamente");
            header("refresh:5;url=index.php");
            exit;
        } else {
            echo ("Error al actualizar la clase");
            header("refresh:5;url=index.php");
            exit;
        }
    }
}
if (($_SERVER['REQUEST_METHOD']  == 'POST')) {


    $action = ($_POST['action'] ?? "");


    if ($action === "eliminar") {

        $datos = [
            "materia" => $_POST["materia"],
            "grado" => $_POST["grado"]
        ];
    }

    $model = new model();
    $resultado = $model->EliminarDatos($datos);

    if ($resultado) {
        echo ("El plan de clase se elimino correctamente");
        header("refresh:5;url=index.php");
        exit;
    } else {
        echo ("Error al eliminar la clase");
        header("refresh:5;url=index.php");
        exit;
    }
}
