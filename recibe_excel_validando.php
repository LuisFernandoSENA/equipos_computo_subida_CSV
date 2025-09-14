<?php
require_once("db/connection.php");
$db = new Database();
$con = $db->conectar();
session_start();

$db = new Database();
$con = $db->conectar(); // Conexión con PDO

$tipo       = $_FILES['dataCliente']['type'];
$tamanio    = $_FILES['dataCliente']['size'];
$archivotmp = $_FILES['dataCliente']['tmp_name'];
$lineas     = file($archivotmp);

$i = 0;

foreach ($lineas as $linea) {
    $cantidad_registros = count($lineas);
    $cantidad_regist_agregados = $cantidad_registros - 1;

    if ($i != 0) { // Ignorar la primera fila (encabezados)
        $datos = explode(";", $linea);

        $nombre_dueño      = !empty($datos[0]) ? trim($datos[0]) : '';
        $documento_dueño   = !empty($datos[1]) ? trim($datos[1]) : '';
        $correo_dueño      = !empty($datos[2]) ? trim($datos[2]) : '';
        $telefono_dueño    = !empty($datos[3]) ? trim($datos[3]) : '';
        $tipo_equipo       = !empty($datos[4]) ? trim($datos[4]) : '';
        $marca             = !empty($datos[5]) ? trim($datos[5]) : '';
        $modelo            = !empty($datos[6]) ? trim($datos[6]) : '';
        $numero_serie      = !empty($datos[7]) ? trim($datos[7]) : '';
        $sistema_operativo = !empty($datos[8]) ? trim($datos[8]) : '';
        $procesador        = !empty($datos[9]) ? trim($datos[9]) : '';
        $memoria_ram       = !empty($datos[10]) ? trim($datos[10]) : '';
        $almacenamiento    = !empty($datos[11]) ? trim($datos[11]) : '';

        if (!empty($numero_serie)) {
            // Verificar si el equipo ya existe
            $check = $con->prepare("SELECT numero_serie FROM equipos_computo WHERE numero_serie = ?");
            $check->execute([$numero_serie]);

            if ($check->rowCount() == 0) {
                // Insertar nuevo
                $insert = $con->prepare("INSERT INTO equipos_computo(
                    nombre_dueño, documento_dueño, correo_dueño, telefono_dueño, 
                    tipo_equipo, marca, modelo, numero_serie, 
                    sistema_operativo, procesador, memoria_ram, almacenamiento
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $insert->execute([
                    $nombre_dueño, $documento_dueño, $correo_dueño, $telefono_dueño,
                    $tipo_equipo, $marca, $modelo, $numero_serie,
                    $sistema_operativo, $procesador, $memoria_ram, $almacenamiento
                ]);
            } else {
                // Actualizar existente
                $update = $con->prepare("UPDATE equipos_computo SET 
                    nombre_dueño = ?, documento_dueño = ?, correo_dueño = ?, telefono_dueño = ?, 
                    tipo_equipo = ?, marca = ?, modelo = ?, 
                    sistema_operativo = ?, procesador = ?, memoria_ram = ?, almacenamiento = ?
                    WHERE numero_serie = ?");
                
                $update->execute([
                    $nombre_dueño, $documento_dueño, $correo_dueño, $telefono_dueño,
                    $tipo_equipo, $marca, $modelo,
                    $sistema_operativo, $procesador, $memoria_ram, $almacenamiento,
                    $numero_serie
                ]);
            }
        }
    }
    $i++;
}
?>

<a href="index.php">Atras</a>
