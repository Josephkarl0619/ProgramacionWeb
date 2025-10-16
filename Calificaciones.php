<?php 
$alumnos = ["Yo","Yomero","Yomero2","Yomero3","Yomero4","Yomero5","Yomero6","Yomero7","Yomero8","Yomero9"];
$calificaciones = ["0","1","2","3","4","5","6","7","8","9","10","NP"];
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Captura de Calificaciones</title>
</head>
<body>
    <h1>Captura de Calificaciones</h1>
    <form method="POST" action="estadisticas.php">
        <table border="1" cellpadding="5">
            <tr>
                <th>Nombre</th>
                <th>Calificación</th>
            </tr>

            <?php foreach($alumnos as $alumno): ?>
            <tr>
                <td>
                    <label><?php echo $alumno; ?></label>
                </td>
                <td>
                    <select name="calificaciones[<?php echo $alumno; ?>]">
                        <?php foreach($calificaciones as $calif): ?>
                        <option value="<?php echo $calif; ?>"><?php echo $calif; ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <input type="submit" value="Enviar calificaciones">
    </form>
</body>
</html>

