<?php

include "../db/conexion.php";

class model{

    
    public function ObtenerDatos(){


        $stmt= Conexion::conectar()->prepare("SELECT * FROM plan");

        $stmt->execute();

        $datos = $stmt->fetchAll(PDO::FETCH_CLASS);

        return($datos);

        $stmt=null;

    }

    public function ObtenerDatosMateria($datos){

        
        $stmt= Conexion::conectar()->prepare("SELECT * FROM plan where materia = :materia");

        $stmt->bindParam(":materia", $datos["materia"], PDO::PARAM_STR);

        $stmt->execute();

        $datos = $stmt->fetchAll(PDO::FETCH_CLASS);

        return($datos);

        $stmt=null;
    }

    public function ObtenerDatosGrado($datos){

        
        $stmt= Conexion::conectar()->prepare("SELECT * FROM plan where grado = :grado");

        $stmt->bindParam(":grado", $datos["grado"], PDO::PARAM_STR);

        $stmt->execute();

        $datos = $stmt->fetchAll(PDO::FETCH_CLASS);

        return($datos);

        $stmt=null;
    }


     public function InsertarDatos($datos){


        $stmt= Conexion::conectar()->prepare("INSERT INTO plan(titulo, materia, grado, objetivos, actividades, recursos) 
        VALUES (:titulo, :materia, :grado, :objetivos, :actividades, :recursos)");

        $stmt->bindParam(":titulo", $datos["titulo"], PDO::PARAM_STR);
        $stmt->bindParam(":materia", $datos["materia"], PDO::PARAM_STR);  
        $stmt->bindParam(":grado", $datos["grado"], PDO::PARAM_STR);
        $stmt->bindParam(":objetivos", $datos["objetivos"], PDO::PARAM_STR);
        $stmt->bindParam(":actividades", $datos["actividades"], PDO::PARAM_STR);
        $stmt->bindParam(":recursos", $datos["recursos"], PDO::PARAM_STR);
       
       
        
       if($stmt->execute()){
            return "ok";
        }else{
            return "error";
       }

        $stmt=null;



    }

    public function ActualizarDatos($datos){


        $stmt= Conexion::conectar()->prepare("UPDATE plan SET titulo = :titulo , materia = :materia,
        grado = :grado, objetivos = :objetivos, actividades = :actividades, recursos = :recursos WHERE id = :id");

        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);        
        $stmt->bindParam(":titulo", $datos["titulo"], PDO::PARAM_STR);
        $stmt->bindParam(":materia", $datos["materia"], PDO::PARAM_STR);  
        $stmt->bindParam(":grado", $datos["grado"], PDO::PARAM_STR);
        $stmt->bindParam(":objetivos", $datos["objetivos"], PDO::PARAM_STR);
        $stmt->bindParam(":actividades", $datos["actividades"], PDO::PARAM_STR);
        $stmt->bindParam(":recursos", $datos["recursos"], PDO::PARAM_STR);
       
       
        
       if($stmt->execute()){
            return "ok";
        }else{
            return "error";
       }

        $stmt=null;


    }

      public function EliminarDatos($datos){


        $stmt= Conexion::conectar()->prepare("DELETE from plan WHERE id = :id AND  materia = :materia AND grado = :grado");

        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);        
        $stmt->bindParam(":materia", $datos["materia"], PDO::PARAM_STR);
        $stmt->bindParam(":grado", $datos["grado"], PDO::PARAM_STR); 
        
       if($stmt->execute()){
            return "ok";
        }else{
            return "error";
       }

        $stmt=null;


    }
}