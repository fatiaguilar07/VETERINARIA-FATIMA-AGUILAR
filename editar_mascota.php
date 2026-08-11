<?php

require_once "clases/MascotaDAO.php";

$dao = new MascotaDAO();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$mascota = $dao->obtenerMascotaPorId($id);

if (!$mascota) {
    header("Location: index.php");
    exit;
}


// GUARDAR CAMBIOS
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $edad = $_POST['edad'];
    $peso = $_POST['peso'];
    $color = $_POST['color'];
    $responsable = $_POST['responsable'];
    $telefono = $_POST['telefono'];

    $dao->actualizarMascota(
        $id,
        $nombre,
        $especie,
        $raza,
        $edad,
        $peso,
        $color,
        $responsable,
        $telefono
    );

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Mascota</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="w3-light-grey">

<div class="w3-container w3-padding-32">
    <div class="w3-card-4 w3-white" style="max-width: 900px; margin: auto; border-radius: 12px; overflow: hidden;">
        <div class="w3-container w3-blue w3-padding-24">
            <h2 class="w3-margin-0"><i class="fa fa-edit w3-margin-right"></i>Editar ficha de mascota</h2>
            <p class="w3-margin-top w3-small">Actualiza la información del paciente de forma rápida y ordenada.</p>
        </div>

        <form method="POST" class="w3-container w3-padding-24">
            <div class="w3-row-padding">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-dark-grey"><b>Nombre</b></label>
                    <input class="w3-input w3-border w3-round" type="text" name="nombre" value="<?php echo htmlspecialchars($mascota['nombre']); ?>" required>
                </div>
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-dark-grey"><b>Especie</b></label>
                    <input class="w3-input w3-border w3-round" type="text" name="especie" value="<?php echo htmlspecialchars($mascota['especie']); ?>" required>
                </div>
            </div>

            <div class="w3-row-padding">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-dark-grey"><b>Raza</b></label>
                    <input class="w3-input w3-border w3-round" type="text" name="raza" value="<?php echo htmlspecialchars($mascota['raza']); ?>" required>
                </div>
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-dark-grey"><b>Edad</b></label>
                    <input class="w3-input w3-border w3-round" type="number" name="edad" value="<?php echo $mascota['edad']; ?>" required>
                </div>
            </div>

            <div class="w3-row-padding">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-dark-grey"><b>Peso (Kg)</b></label>
                    <input class="w3-input w3-border w3-round" type="number" step="0.01" name="peso" value="<?php echo $mascota['peso_actual']; ?>" required>
                </div>
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-dark-grey"><b>Alergias / Señas</b></label>
                    <input class="w3-input w3-border w3-round" type="text" name="color" value="<?php echo htmlspecialchars($mascota['color_senas']); ?>">
                </div>
            </div>

            <div class="w3-row-padding">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-dark-grey"><b>Responsable</b></label>
                    <input class="w3-input w3-border w3-round" type="text" name="responsable" value="<?php echo htmlspecialchars($mascota['nombre_responsable']); ?>">
                </div>
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-dark-grey"><b>Teléfono / Observaciones</b></label>
                    <input class="w3-input w3-border w3-round" type="text" name="telefono" value="<?php echo htmlspecialchars($mascota['telefono_emergencia']); ?>">
                </div>
            </div>

            <div class="w3-bar w3-margin-top">
                <button type="submit" class="w3-button w3-blue w3-round-large">
                    <i class="fa fa-save w3-margin-right"></i>Guardar cambios
                </button>
                <a href="index.php" class="w3-button w3-grey w3-round-large">
                    <i class="fa fa-arrow-left w3-margin-right"></i>Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>