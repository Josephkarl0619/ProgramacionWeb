<?php
// Recibir los datos mediante $_REQUEST
$calificaciones_recibidas = array();
$alumnos_calificaciones = array(); // Array para almacenar alumno a calificación

// Verificar si se recibieron datos, vi que isset se usaba para impedir que se reciban variables de tipo null,
// asi si hay un 0 es un 0 y no un valor null inexistente
if (isset($_REQUEST['calificaciones'])) {
    $calificaciones_array = $_REQUEST['calificaciones'];
    
    // Obtener todas las calificaciones
    foreach ($calificaciones_array as $alumno => $calificacion) {
        $calificaciones_recibidas[] = $calificacion;
        $alumnos_calificaciones[$alumno] = $calificacion;
    }
}

// Procesar las calificaciones
$calificaciones_numericas = array();
$alumnos_con_np = array();
$total_alumnos = count($calificaciones_recibidas);
$aprobados = 0;
$reprobados = 0;

foreach ($calificaciones_recibidas as $calificacion) {
    if ($calificacion == 'NP') {
        $alumnos_con_np[] = $calificacion;
    } else {
        $calif_numerica = (int)$calificacion;
        $calificaciones_numericas[] = $calif_numerica;
        
        if ($calif_numerica >= 6) {
            $aprobados++;
        } else {
            $reprobados++;
        }
    }
}


$total_con_calificacion = count($calificaciones_numericas);

// Calcular los porcentajes
if ($total_con_calificacion > 0) {
    $porcentaje_aprobados = ($aprobados / $total_con_calificacion) * 100;
    $porcentaje_reprobados = ($reprobados / $total_con_calificacion) * 100;
} else {
    $porcentaje_aprobados = 0;
    $porcentaje_reprobados = 0;
}

// Aprovechamiento general/promedio
$suma_calificaciones = 0;
foreach ($calificaciones_numericas as $calif) {
    $suma_calificaciones = $suma_calificaciones + $calif;
}

if ($total_con_calificacion > 0) {
    $aprovechamiento_gral = $suma_calificaciones / $total_con_calificacion;
} else {
    $aprovechamiento_gral = 0;
}

// Mejor y peor calificacion
if ($total_con_calificacion > 0) {
    $mejor_calificacion = $calificaciones_numericas[0];
    $peor_calificacion = $calificaciones_numericas[0];
    
    foreach ($calificaciones_numericas as $calif) {
        if ($calif > $mejor_calificacion) {
            $mejor_calificacion = $calif;
        }
        if ($calif < $peor_calificacion) {
            $peor_calificacion = $calif;
        }
    }
} else {
    $mejor_calificacion = 0;
    $peor_calificacion = 0;
}

// Igualo los alumnos en area de oportunidades a calificacion <= 5
$alumnos_area_oportunidades = 0;
foreach ($calificaciones_numericas as $calif) {
    if ($calif <= 5) {
        $alumnos_area_oportunidades++;
    }
}

// Esto para redondear
$aprovechamiento_gral_mostrar = round($aprovechamiento_gral, 2);
$porcentaje_aprobados_mostrar = round($porcentaje_aprobados, 2);
$porcentaje_reprobados_mostrar = round($porcentaje_reprobados, 2);
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Estadisticas de Calificaciones</title>
    <style>
        table { border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .notificacion { color: red; font-weight: bold; margin: 10px 0; }
        .tabla-calificaciones { margin-top: 30px; }
        .aprobado { background-color: #d4edda; }
        .reprobado { background-color: #f8d7da; }
        .np { background-color: #fff3cd; }
    </style>
</head>
<body>
    <h1>Estadisticas</h1>
    
    <div id="estadisticas">
       
        <table>
            <tr>
                <th>Estadística</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Aprovechamiento General</td>
                <td><?php echo $aprovechamiento_gral_mostrar; ?></td>
            </tr>
            <tr>
                <td>Porcentaje de Aprobados</td>
                <td><?php echo $porcentaje_aprobados_mostrar; ?>%</td>
            </tr>
            <tr>
                <td>Porcentaje de Reprobados</td>
                <td><?php echo $porcentaje_reprobados_mostrar; ?>%</td>
            </tr>
            <tr>
                <td>Mejor Calificación</td>
                <td><?php echo $mejor_calificacion; ?></td>
            </tr>
            <tr>
                <td>Peor Calificación</td>
                <td><?php echo $peor_calificacion; ?></td>
            </tr>
            <tr>
                <td>Alumnos en Área de Oportunidades</td>
                <td><?php echo $alumnos_area_oportunidades; ?></td>
            </tr>
        </table>
        
        <?php if (count($alumnos_con_np) > 0) { ?>
        <div class="notificacion" id="notificacion-np">
            Notificación: Hay <?php echo count($alumnos_con_np); ?> alumno(s) con NP
        </div>
        <?php } ?>

    </div>

    <!-- Incluyo la tabla de calificaciones para poder comprobar cosas como el prom o los porcentajes -->
    <div class="tabla-calificaciones">
        <h2>Calificaciones de los Alumnos</h2>
        <table>
            <tr>
                <th>Nombre del Alumno</th>
                <th>Calificación</th>
                <th>Estado</th>
            </tr>
            <?php foreach ($alumnos_calificaciones as $alumno => $calificacion): ?>
            <tr>
                <td><?php echo $alumno; ?></td>
                <td><?php echo $calificacion; ?></td>
                <td>
                    <?php 
                    if ($calificacion == 'NP') {
                        echo 'No Presentado';
                    } else if ((int)$calificacion >= 6) {
                        echo 'Aprobado';
                    } else {
                        echo 'Reprobado';
                    }
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <br><!-- Lo necesitaba para hacer pruebas y lo deje -->
    <a href="calificaciones.php">Regresar a Captura de Calificaciones</a>
</body>
</html>
