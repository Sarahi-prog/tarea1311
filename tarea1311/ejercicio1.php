<?php
    // Verificar si se envió el parámetro 'cbxdia'
    if (!isset($_GET['cbxdia']) || $_GET['cbxdia'] == 0) {
        echo "<h2>Por favor selecciona un día desde el formulario.</h2>";
        echo "<a href='index.html'>← Volver</a>";
        exit;
    }

    $dia = $_GET['cbxdia'];

    // Variables iniciales
    $dia_sel = "";
    $horaStart_sel = "";
    $horaEnd_sel = "";
    $entorno_sel = "";
    $ambiente_sel = "";
    $prof1 = "";
    $curso1 = "";

    // Lógica según el día seleccionado
    switch ($dia) {
        case 1:
            $dia_sel = "Lunes";
            $horaStart_sel = "01:30 PM";
            $horaEnd_sel = "05:30 PM";
            $prof1 = "Luigui Colque";
            $curso1 = "BACKEND DEVELOPER WEB - TALLER";
            $entorno_sel = "Presencial";
            $ambiente_sel = "Laboratorio 204";
            break;

        case 2:
            $dia_sel = "Martes";
            $horaStart_sel = "01:30 PM";
            $horaEnd_sel = "05:30 PM";
            $prof1 = "Luigui Colque";
            $curso1 = "BACKEND DEVELOPER WEB - TALLER";
            $entorno_sel = "Presencial";
            $ambiente_sel = "Laboratorio 204";
            break;

        case 3:
            $dia_sel = "Miércoles";
            $horaStart_sel = "04:30 PM";
            $horaEnd_sel = "06:00 PM";
            $prof1 = "Josselyn Mamani";
            $curso1 = "TÉCNICAS DE LA COMUNICACIÓN";
            $entorno_sel = "Virtual";
            $ambiente_sel = "Teams";
            break;

        case 4:
            $dia_sel = "Jueves";
            $horaStart_sel = "01:45 PM";
            $horaEnd_sel = "05:45 PM";
            $prof1 = "Jesús Villanueva";
            $curso1 = "BACKEND DEVELOPER WEB - TEC";
            $entorno_sel = "Presencial";
            $ambiente_sel = "Laboratorio 307 - 304";
            break;

        case 5:
            $dia_sel = "Viernes";
            $curso1 = "NO HAY CLASES ";
            break;

        case 6:
            $dia_sel = "Sábado";
            $curso1 = "DIA NO LABORAL";
            $entorno_sel = "—";
            $ambiente_sel = "Casa";
            break;

        case 7:
            $dia_sel = "Domingo";
            $curso1 = "DIA NO LABORAL";
            $entorno_sel = "—";
            $ambiente_sel = "Casa";
            break;

        default:
            $dia_sel = "Día no válido";
            $curso1 = "Selecciona un día correcto.";
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horario <?= htmlspecialchars($dia_sel) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Horario: <?= htmlspecialchars($dia_sel) ?></h1>
    <hr color="red">

    <table border="1" cellpadding="8">
        <tr>
            <th>Hora de inicio</th>
            <th>Docente</th>
            <th>Curso</th>
            <th>Entorno</th>
            <th>Ambiente</th>
            <th>Hora de término</th>
        </tr>
        <tr>
            <td><?= htmlspecialchars($horaStart_sel) ?></td>
            <td><?= htmlspecialchars($prof1) ?></td>
            <td><?= htmlspecialchars($curso1) ?></td>
            <td><?= htmlspecialchars($entorno_sel) ?></td>
            <td><?= htmlspecialchars($ambiente_sel) ?></td>
            <td><?= htmlspecialchars($horaEnd_sel) ?></td>
        </tr>
    </table>

    <br>
    <a href="index.html">← Volver</a>
</body>
</html>

