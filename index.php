<?php
//Alumno: Angel Daniel Carmona Conde
$host="localhost";
$usuario="root";
$password="";
$basededatos="api";

$conexion = new mysqli($host,$usuario,$password,$basededatos);

if($conexion->connect_error){
    die("Conexion no establecida". $conexion->connect_error);
}

header("Content-Type: application/json");
$metodo= $_SERVER['REQUEST_METHOD'];

$path= isset($_SERVER['PATH_INFO'])?$_SERVER['PATH_INFO']:'/';
$buscarid = explode('/', $path);
$id= ($path!=='/') ? end($buscarid):null;


switch($metodo){

    //SELECT usuarios
    case 'GET':
        consultaSelect($conexion, $id);
        break; 
    //INSERT
    case 'POST':
        insertar($conexion);
        break; 
    //UPDATE
    case 'PUT':
        actualizar($conexion, $id);
        break; 
    //DELETE
    case 'DELETE':
        borrar($conexion, $id);
        break; 
    default:
        echo "Metodo no permitido";
        break;
}

function consultaSelect($conexion, $id){
    $sql= ($id==null) ? "SELECT * FROM usuarios" : "SELECT * FROM usuarios WHERE id=$id";
    $resultado= $conexion->query($sql);

    if($resultado){
        $datos= array();
        while($fila= $resultado->fetch_assoc()){
            $datos[]= $fila;
        }
        echo json_encode($datos);
    }
}

function insertar($conexion){
    $dato= json_decode(file_get_contents('php://input'),true);
    $nombre= $dato['nombre'];

    $sql= "INSERT INTO usuarios(nombre) VALUES ('$nombre')";
    $resultado= $conexion->query($sql);

    if($resultado){
        $dato['id'] = $conexion->insert_id;
        echo json_encode($dato);
    }else{
        echo json_encode(array('error'=>'Error al crear usuario'));
    }
}

function borrar($conexion, $id){
    echo("el id a borrar es". $id);

    $sql= "DELETE FROM usuarios WHERE id = $id";
    $resultado= $conexion->query($sql);

    if($resultado){
        $dato['id'] = $conexion->insert_id;
        echo json_encode(array('mensaje'=>'usuario borrado'));
    }else{
        echo json_encode(array('error'=>'Error al crear usuario'));
    }
}

function actualizar($conexion, $id){

    $dato= json_decode(file_get_contents('php://input'),true);
    $nombre= $dato['nombre'];

    echo("el id a editar es: ". $id . "con el dato " . $nombre);

    $sql= "UPDATE usuarios set nombre = '$nombre' WHERE id = $id";
    $resultado= $conexion->query($sql);

        if($resultado){
        $dato['id'] = $conexion->insert_id;
        echo json_encode(array('mensaje'=>'usuario actualizado'));
    }else{
        echo json_encode(array('error'=>'Error al actualizar el usuario'));
    }
}

?>