<?php
require_once "clases/MascotaDAO.php";
require_once "clases/Mascota.php";

function limpiarEntrada($datos) {
    $datos = trim($datos);
    $datos = stripslashes($datos);
    $datos = htmlspecialchars($datos);
    return $datos;
}

$mensajeAlerta = "";
$dao = new MascotaDAO();

// Guardar mascota al presionar el botón
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_guardar'])) {
    try {
        // Campos requeridos por el usuario
        $nombre          = limpiarEntrada($_POST['nombre']);
        $especie         = limpiarEntrada($_POST['especie']);
        $raza            = limpiarEntrada($_POST['raza']);
        $peso            = (float)limpiarEntrada($_POST['peso']);
        $dni_propietario = limpiarEntrada($_POST['dni_propietario']);
        $alergias        = limpiarEntrada($_POST['alergias']);
        $observaciones   = limpiarEntrada($_POST['observaciones']);

        // Mapeo seguro para mantener compatibilidad con tu clase Mascota actual sin romper la BD:
        $edad        = 0; 
        $color       = !empty($alergias) ? "Alergias: " . $alergias : "Sin alergias";
        $responsable = "DNI: " . $dni_propietario;
        $telefono    = !empty($observaciones) ? $observaciones : "N/A";

        $nuevaMascota = new Mascota($nombre, $especie, $raza, $edad, $peso, $color, $responsable, $telefono);
        $resultado    = $dao->guardarMascota($nuevaMascota);

        if ($resultado['exito']) {
            $mensajeAlerta = '<div class="w3-panel w3-green w3-padding-16 w3-round">' . $resultado['mensaje'] . '</div>';
        } else {
            $mensajeAlerta = '<div class="w3-panel w3-red w3-padding-16 w3-round">' . $resultado['mensaje'] . '</div>';
        }
    } catch (Exception $e) {
        $mensajeAlerta = '<div class="w3-panel w3-amber w3-padding-16 w3-round">Error de Validación: ' . $e->getMessage() . '</div>';
    }
}

// LÓGICA DE PAGINACIÓN
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) { 
    $pagina = 1; 
}
$cantRegistros = 5;
$inicio = ($pagina > 1) ? (($pagina * $cantRegistros) - $cantRegistros) : 0;

$totalMascotas  = $dao->obtenerTotalMascotas();
$listaMascotas  = $dao->obtenerMascotasPaginadas($inicio, $cantRegistros);
$numeroPaginas  = ceil($totalMascotas / $cantRegistros);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santuario de Mascotas</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="w3-sidebar w3-light-grey w3-bar-block" style="width:18%;">
    <h3 class="w3-bar-item w3-bold">Santuario</h3>
    <a href="#registro-pacientes" class="w3-bar-item w3-button"><i class="fa fa-plus"></i> Registro</a>
    <a href="#lista-pacientes" class="w3-bar-item w3-button"><i class="fa fa-list"></i> Lista y Paginación</a>
</div>

<div style="margin-left:18%; padding: 20px;">

    <?php if (!empty($mensajeAlerta)): ?>
        <?php echo $mensajeAlerta; ?>
    <?php endif; ?>

    <div id="registro-pacientes" class="w3-card-4 w3-white w3-margin-bottom">
        <div class="w3-container w3-blue">
            <h2>Registro de Mascotas</h2>
        </div>

        <form class="w3-container w3-padding-16" method="POST" action="">
            <div class="w3-row-padding">
                <div class="w3-third">
                    <label><b>Nombre de la Mascota</b></label>
                    <input class="w3-input w3-border" type="text" name="nombre" required>
                </div>
                <div class="w3-third">
                    <label><b>Especie</b></label>
                    <input class="w3-input w3-border" type="text" name="especie" placeholder="Ej: Canino, Felino, Ave..." required>
                </div>
                <div class="w3-third">
                    <label><b>Raza</b></label>
                    <input class="w3-input w3-border" type="text" name="raza" required>
                </div>
            </div>

            <div class="w3-row-padding w3-margin-top">
                <div class="w3-half">
                    <label><b>Peso (Kg)</b></label>
                    <input class="w3-input w3-border" type="number" step="0.01" name="peso" required>
                </div>
                <div class="w3-half">
                    <label><b>DNI del Propietario</b></label>
                    <input class="w3-input w3-border" type="text" name="dni_propietario" required>
                </div>
            </div>

            <div class="w3-row-padding w3-margin-top">
                <div class="w3-half">
                    <label><b>Alergias</b></label>
                    <input class="w3-input w3-border" type="text" name="alergias" placeholder="Ej: Ninguna, Penicilina...">
                </div>
                <div class="w3-half">
                    <label><b>Observaciones</b></label>
                    <input class="w3-input w3-border" type="text" name="observaciones" placeholder="Ej: Tratamiento especial...">
                </div>
            </div>

            <div class="w3-container w3-margin-top w3-right-align">
                <button type="reset" class="w3-button w3-grey">Limpiar</button>
                <button type="submit" name="btn_guardar" class="w3-button w3-blue"><i class="fa fa-save"></i> Guardar Mascota</button>
            </div>
        </form>
    </div>

    <div id="lista-pacientes" class="w3-card-4 w3-white">
        <div class="w3-container w3-blue">
            <h2>Pacientes Registrados</h2>
        </div>
        
        <div class="w3-container w3-padding-16 w3-responsive">
            <table class="w3-table-all w3-hoverable">
                <thead>
                    <tr class="w3-light-grey">
                        <th>Nombre</th>
                        <th>Especie</th>
                        <th>Raza</th>
                        <th>Peso</th>
                        <th>DNI Propietario</th>
                        <th>Alergias</th>
                        <th>Observaciones</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listaMascotas)): ?>
                        <tr>
                            <td colspan="8" class="w3-center">No hay mascotas registradas aún.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($listaMascotas as $m): ?>
                            <tr>
                                <td><b><?php echo $m['nombre']; ?></b></td>
                                <td><?php echo $m['especie']; ?></td>
                                <td><?php echo $m['raza']; ?></td>
                                <td><?php echo $m['peso_actual']; ?> Kg</td>
                                <td><?php echo $m['nombre_responsable']; ?></td>
                                <td><?php echo $m['color_senas']; ?></td>
                                <td><?php echo $m['telefono_emergencia']; ?></td>
                                <td>
                                    <a href="editar_mascota.php?id=<?php echo $m['id']; ?>" class="w3-button w3-blue w3-tiny">
                                        <i class="fa fa-edit"></i> Modificar
                                    </a>
                                    <a href="eliminar_mascota.php?id=<?php echo $m['id']; ?>" class="w3-button w3-red w3-tiny" onclick="return confirm('¿Está seguro de eliminar esta mascota?');">
                                        <i class="fa fa-trash"></i> Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="w3-center w3-margin-top">
                <div class="w3-bar">
                    <?php if ($pagina == 1): ?>
                        <a href="#" class="w3-bar-item w3-button w3-border w3-disabled">&laquo;</a>
                    <?php else: ?>
                        <a href="index.php?pagina=<?php echo $pagina - 1; ?>" class="w3-bar-item w3-button w3-border">&laquo;</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $numeroPaginas; $i++): ?>
                        <?php if ($pagina == $i): ?>
                            <a href="index.php?pagina=<?php echo $i; ?>" class="w3-bar-item w3-button w3-border w3-blue"><?php echo $i; ?></a>
                        <?php else: ?>
                            <a href="index.php?pagina=<?php echo $i; ?>" class="w3-bar-item w3-button w3-border"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($pagina == $numeroPaginas || $numeroPaginas == 0): ?>
                        <a href="#" class="w3-bar-item w3-button w3-border w3-disabled">&raquo;</a>
                    <?php else: ?>
                        <a href="index.php?pagina=<?php echo $pagina + 1; ?>" class="w3-bar-item w3-button w3-border">&raquo;</a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>