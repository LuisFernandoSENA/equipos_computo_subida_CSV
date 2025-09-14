<?php
require_once("db/connection.php");
$db = new Database();
$con = $db->conectar();
session_start();

if (isset($_POST["registrar"])) {
    // Datos del dueño
    $nombre_dueño   = $_POST['nombre_dueño'];
    $documento_dueño= $_POST['documento_dueño'];
    $correo_dueño   = $_POST['correo_dueño'];
    $telefono_dueño = $_POST['telefono_dueño'];

    // Datos del equipo
    $tipo_equipo    = $_POST['tipo_equipo'];
    $marca          = $_POST['marca'];
    $modelo         = $_POST['modelo'];
    $numero_serie   = $_POST['numero_serie'];
    $sistema_op     = $_POST['sistema_operativo'];
    $procesador     = $_POST['procesador'];
    $memoria_ram    = $_POST['memoria_ram'];
    $almacenamiento = $_POST['almacenamiento'];

    // Validación básica
    if (
        empty($nombre_dueño) || empty($documento_dueño) || empty($tipo_equipo) || 
        empty($marca) || empty($modelo) || empty($numero_serie)
    ) {
        echo '<script>alert("Hay campos obligatorios vacíos");</script>';
        echo '<script>window.location="index.php"</script>';
    } else {
        try {
            // Validar si ya existe ese número de serie
            $sql = $con->prepare("SELECT * FROM equipos_computo WHERE numero_serie = :numserie");
            $sql->bindParam(':numserie', $numero_serie);
            $sql->execute();

            if ($sql->rowCount() > 0) {
                echo '<script>alert("El número de serie ya existe en el sistema");</script>';
                echo '<script>window.location="index.php"</script>';
            } else {
                // Insertar en la tabla
                $insertSQL = $con->prepare("INSERT INTO equipos_computo
                (nombre_dueño, documento_dueño, correo_dueño, telefono_dueño, 
                 tipo_equipo, marca, modelo, numero_serie, sistema_operativo, 
                 procesador, memoria_ram, almacenamiento) 
                VALUES 
                (:nombre_dueño, :documento_dueño, :correo_dueño, :telefono_dueño, 
                 :tipo_equipo, :marca, :modelo, :numero_serie, :sistema_operativo, 
                 :procesador, :memoria_ram, :almacenamiento)");


                $insertSQL->execute();

                echo '<script>alert("Equipo registrado correctamente");</script>';
                echo '<script>window.location="index.php"</script>';
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Equipos de Cómputo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <!-- Formulario manual -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Registro Manual de Equipos</h4>
        </div>
        <div class="card-body">
            <form action="index.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                
                <h5 class="text-secondary">Datos del Dueño</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre completo *</label>
                        <input type="text" name="nombre_dueño" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Documento de identidad *</label>
                        <input type="text" name="documento_dueño" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo_dueño" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono_dueño" class="form-control">
                    </div>
                </div>

                <h5 class="text-secondary mt-4">Datos del Equipo</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tipo de equipo *</label>
                        <select name="tipo_equipo" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="PC">PC</option>
                            <option value="Laptop">Laptop</option>
                            <option value="Servidor">Servidor</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Marca *</label>
                        <input type="text" name="marca" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Modelo *</label>
                        <input type="text" name="modelo" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Número de serie *</label>
                        <input type="text" name="numero_serie" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sistema operativo</label>
                        <input type="text" name="sistema_operativo" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Procesador</label>
                        <input type="text" name="procesador" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Memoria RAM</label>
                        <input type="text" name="memoria_ram" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Almacenamiento</label>
                        <input type="text" name="almacenamiento" class="form-control">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" name="registrar" class="btn btn-success">Registrar Equipo</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Formulario CSV -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">Subir Archivo CSV</h4>
        </div>
        <div class="card-body">
            <form action="recibe_excel_validando.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="file" class="form-label">Selecciona archivo CSV:</label>
                    <input type="file" name="dataCliente" id="file" class="form-control" accept=".csv" required>
                </div>
                <button type="submit" name="subir" class="btn btn-primary">Subir CSV</button>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
