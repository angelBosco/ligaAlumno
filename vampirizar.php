<?php
include_once "modelo/Equipo.php";

$equipoGanador = null;

if (isset($_POST['PuntosVamp'])) {

    $id1 = $_POST['id1'];
    $id2 = $_POST['id2'];

    $equipoGanador = Equipo::compararEquipos($id1, $id2);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Equipo mas fuerte</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-primary mb-4">
            Resultado de la comparación
        </h2>

        <?php if ($equipoGanador != null) { ?>

            <div class="alert alert-success">

                <h4>
                    🏆 Ganador:
                    <?= $equipoGanador->get_nombre() ?>
                </h4>

                <p>
                    <strong>Puntos:</strong>
                    <?= $equipoGanador->get_puntos() ?>
                </p>

            </div>

        <?php } else { ?>

            <div class="alert alert-warning">
                Empate total entre ambos equipos
            </div>

        <?php } ?>

        <a href="index1.php" class="btn btn-primary">
            Volver
        </a>

    </div>

</div>

</body>
</html>